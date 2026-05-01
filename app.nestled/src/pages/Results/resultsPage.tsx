import NavBar from "../../components/nav.tsx";
import "./resultsPage.scss";
import { Link, useLocation } from "react-router-dom";
import Footer from "../../components/footer.tsx";
import { useState } from "react";

function ResultsPage() {
  const location = useLocation();
  interface Property {
    id: number;
    address: string;
    suburb: string;
    postcode: number;
    price: number;
    bedrooms: number | string;
    bathrooms: number;
    url: string;
    building: string;
    office: string;
    this: any;
  }

  const propertyData = location.state || [];
  const properties: Property[] = propertyData || [];

  const [list, setList] = useState<Property[]>(propertyData);

  const handleSortChange = (event: React.ChangeEvent<HTMLSelectElement>) => { // sort the list of properties by price when the user selects an option from the dropdown menu
    const criteria = event.target.value;
    let sortedList = [...list];
    switch (criteria) {
      case "LowToHigh":
        sortedList.sort((a, b) => a.price - b.price);
        break;
      case "HighToLow":
        sortedList.sort((a, b) => b.price - a.price);
        break;
      default:
        return;
    }

    setList(sortedList);
  };



  //const suburbs  = Object.values(properties).map(obj => obj[keyToExtract]);
  const uniqueSuburbs = [...new Set(properties.map((p) => p.suburb))];
  // for postcodes => const uniquePostCodes = [...new Set(properties.map)]
  const formatter = new Intl.ListFormat("en", {
    style: "long",
    type: "conjunction",
  });

  const uniqueSuburbsFormatted = formatter.format(uniqueSuburbs); //formats the array of suburbs into a string with commas and "and" before the last item

  const slugify = (text: string) => text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); //regex to replace spaces and special characters with hyphens for URL slugs

  return (
    <>
      <div className="resultsPage">
        <NavBar></NavBar>
        <div className="propertyList">
          <label htmlFor="sort">Sort by</label>
          <select id="sort" name="sort" onChange={handleSortChange}>
            <option value="" disabled selected hidden>-- Select an option --</option>
            <option value="LowToHigh">Price(Low to High)</option>
            <option value="HighToLow">Price(High to Low)</option>
          </select>

          <h3>
            {properties.length} properties available for rent in{" "}
            {uniqueSuburbsFormatted}{" "}
          </h3>
          {list.map((property) => (
            // The parentheses mean the JSX is returned immediately
            <Link key={property.id} to={`/properties/${property.id}/${slugify(property.address)}-${slugify(property.suburb)}`} className="propertyLink">
              <div className="results" key={property.id}>
                <img
                  id="propertyImg"
                  src={`src/assets/propertyImages/${property.url}`}
                ></img>
                <h2 id="price">{`${property.price}pw`}</h2>
                <h3 className="resultsHeader" id="address">
                  {property.address}, {property.suburb} {property.postcode}
                </h3>
                <div className="propertyInfo">
                  <h4 id="bedrooms">{property.bedrooms}</h4>
                  <img id="bedroomsImg" src="src\assets\bedrooms.png" />
                  <h4 id="bathrooms">{property.bathrooms}</h4>
                  <img id="bathroomsImg" src="src\assets\bathrooms.png" />
                  <h4 id="building">{property.building}</h4>
                </div>
              </div>
            </Link>
          ))}
        </div>
      </div>

      <Footer></Footer>
    </>
  );
}

export default ResultsPage;
