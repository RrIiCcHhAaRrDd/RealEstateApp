import NavBar from '../../components/nav.tsx';
import '../../components/nav.scss'
import { useParams } from 'react-router-dom';
import { useEffect, useState } from 'react';
import './propertyView.scss';
import Footer from '../../components/footer.tsx';
import main from '../../components/aiGenerator.tsx';
import GoogleMap from '../../components/googleMap.tsx';



function propertyView() {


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
        agent: string;
        this: any;
    }

    const { id } = useParams<{ id: string }>();
    const [property, setProperty] = useState<Property | null>(null);
    const [loading, setLoading] = useState(true);
    const [description, setDescription] = useState<string>(''); // State to hold the generated description

    const baseURL = import.meta.env.VITE_API_BASE_URL

    useEffect(() => {
        console.log(id);
        // We only send the ID to the API
        fetch(`${baseURL}/${id}`)
            .then(res => res.json())
            .then(data => {
                setProperty(data.data);
                setLoading(false);
                main(`only write 1 description (around 150 words) for a property with ${data.data.bedrooms} bedrooms and ${data.data.bathrooms} bathrooms located in ${data.data.suburb}, ${data.data.postcode}. The property is called ${data.data.building}. You can invent features unique to the property`, setDescription);
            })
            .catch(err => console.error('Error fetching property:', err));
    }, [id]);

    if (loading) return <div>Loading property details...</div>;
    if (!property) return <div>Property not found.</div>;

    console.log(`this is the fetched property:`, property);





    return (
        <div className='propertyViewPage'>
            <NavBar></NavBar>

            <div className='propertyColumn'>
                <img
                    id="propertyImg"
                    src={`/src/assets/propertyImages/${property.url}`}
                ></img>
                <div className='propertyDetailsContainer'>
                    <div className='propertyDetails'>

                        <h3>{property.price.toLocaleString('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 0 })} pw</h3>
                        <h3>{property.address}, {property.suburb} {property.postcode}</h3>
                        <h4 id="building">{property.building}</h4>
                        <div className="propertyBandB">

                            <h4 id="bedrooms">{property.bedrooms} Beds</h4>
                            <img id="bedroomsImg" src="/src/assets/bedrooms.png" />
                            <h4 id="bathrooms">{property.bathrooms} Baths</h4>
                            <img id="bathroomsImg" src="/src/assets/bathrooms.png" />

                        </div>
                    </div>
                    <div className='propertyAgent'>
                        <h3 id='office'>{property.office}</h3>
                        <h3 id='agent'>{property.agent}</h3>

                    </div>


                </div>

                <div className='propertyDescription'>
                    <h3>Description</h3>
                    <p>{description}</p>
                </div>

                <GoogleMap address={property.address} suburb={property.suburb} />

            </div>

            <Footer></Footer>
        </div>


    )
};

export default propertyView;