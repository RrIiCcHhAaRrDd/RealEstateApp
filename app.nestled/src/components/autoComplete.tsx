import { useEffect, useState } from "react";
import { useForm } from "react-hook-form";
import allSuggestions from "./suggestionList.tsx";
import "./autoComplete.scss";
import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";
import { faMagnifyingGlass } from "@fortawesome/free-solid-svg-icons";
import { faMapMarker } from "@fortawesome/free-solid-svg-icons";
import Modal from "./Modal.tsx";
import "./modal.scss";
import { useNavigate } from "react-router-dom";
import { fetchData } from "./fetchData.tsx";
import SliderRange from "./rangeSlider.tsx";
import inputSanitization from "../utils/inputSanitization.tsx";

const mapMarker = <FontAwesomeIcon icon={faMapMarker} />;
const element = <FontAwesomeIcon icon={faMagnifyingGlass} />;

function AutoSuggest() {
  const [suggestions, setSuggestions] = useState<string[]>([]);
  const [showFilteredSuggestions, setShowFilteredSuggestions] = useState(false);
  const [showAllInitialSuggestions, setShowAllInitialSuggestions] =
    useState(false);
  const [isOpen, setIsOpen] = useState(false);

  const [apiUrl, setApiUrl] = useState("");
  const [apiData, setApiData] = useState([]);

  const navigate = useNavigate();

  type FormFields = {
    inputValue: string;
    priceRange: number[];
    buildingType: string;
    bedrooms: number;
    bathrooms: number;
    bathroomRange: [];
    //missing rent/buy
  };

  // Initialize react-hook-form
  const { register, watch, setValue, control } = useForm<FormFields>({
    defaultValues: {
      priceRange: [0, 2000],
    },
  }
  );

  // Watch the inputValue from react-hook-form's state
  const inputValue = watch("inputValue");
  const buildingType = watch("buildingType");
  const bathrooms = watch("bathrooms");
  const bedrooms = watch("bedrooms");
  const priceRange = watch("priceRange");

  // This useEffect responds to changes in inputValue
  useEffect(() => {
    // Filter suggestions based on the inputValue from the form
    if (inputValue && inputValue.length > 0) {
      const filteredSuggestions = allSuggestions.filter((suggestion) =>
        suggestion.toLowerCase().includes(inputValue.toLowerCase())
      );
      setSuggestions(filteredSuggestions);
      setShowFilteredSuggestions(filteredSuggestions.length > 0);
      setShowAllInitialSuggestions(false);
    } else {
      setSuggestions([]);
      setShowFilteredSuggestions(false);
    }
  }, [inputValue]);

  useEffect(() => {
    //Lock scrolling when modal is active
    if (isOpen) {
      document.body.style.overflow = "hidden";
    } else {
      document.body.style.overflow = "unset";
    }
    return () => {
      document.body.style.overflow = "unset";
    };
  }, [isOpen]);

  useEffect(() => {
    const queryParams = [];
    //let queryString = "";
    let baseURL = import.meta.env.VITE_API_BASE_URL;

    if (inputValue) {
      let sanitizedInput = inputSanitization(inputValue);
      queryParams.push(`search=${sanitizedInput}`);
    }
    if (buildingType) {
      queryParams.push(`building=${buildingType}`);
    }
    if (priceRange) {
      queryParams.push(`priceMin=${priceRange[0]}`);
    } else {
    }
    if (priceRange) {
      queryParams.push(`priceMax=${priceRange[1]}`);
    } else {
    }

    if (bedrooms) {
      queryParams.push(`bedrooms=${bedrooms}`);
    }
    if (bathrooms) {
      queryParams.push(`bathrooms=${bathrooms}`);
    }
    const queryString =
      queryParams.length > 0 ? `?${queryParams.join("&")}` : "";

    const newApiUrl = baseURL + queryString;
    console.log(`this is setApiUrlFn ${newApiUrl}`);
    setApiUrl(newApiUrl);
  }, [inputValue, priceRange, bedrooms, bathrooms, setApiUrl]);

  const handleSubmitForm = async () => {
    try {
      //2. send API and receive response, save to state

      const response = await fetchData(apiUrl, setApiData); // the await fn stops after this line until resolved

      navigate("/results", {
        state: response, //
      });

      //3. Navigating and passing Data with useNavigate

      // perhaps i should create a useeffect which is triggered by the calculatedURL which
      // initiates the fetch request, which then triggers the navigate fn
      //NEW tactic - when a user clicks on params, this updates the URL even before we click the submit
    } catch (error) {
      console.error("API call failed:", error);
    }
  };

  const handleSuggestionClick = (suggestion: string) => {
    // Set the form value using setValue
    setValue("inputValue", suggestion, { shouldDirty: true });
    setSuggestions([]);
    setShowFilteredSuggestions(false);
    setShowAllInitialSuggestions(false);
  };

  const handleInputFocus = () => {
    if (inputValue.length === 0) {
      setSuggestions(allSuggestions);
      setShowAllInitialSuggestions(true);
      setShowFilteredSuggestions(false);
    }
  };

  const showFilterButton = () => {
    if (!isOpen) {
      return (
        <button onClick={(e) => setIsOpen(true)}>Filters</button>
      )
    }
  }

  //<button onClick={() => setIsOpen(true)}>Filters</button>


  const handleInputBlur = () => {
    setTimeout(() => {
      setShowFilteredSuggestions(false);
      setShowAllInitialSuggestions(false);
    }, 100);
  };

  const renderSuggestions = () => {
    if (showFilteredSuggestions && suggestions.length > 0) {
      return (
        <ul className="suggestions_list">
          {suggestions.map((suggestion, index) => (
            <li key={index} onClick={() => handleSuggestionClick(suggestion)}>
              {mapMarker}
              {suggestion}
            </li>
          ))}
        </ul>
      );
    } else if (showAllInitialSuggestions && inputValue.length === 0) {
      return (
        <ul className="suggestions_list">
          {allSuggestions.map((suggestion, index) => (
            <li key={index} onClick={() => handleSuggestionClick(suggestion)}>
              <span className="mapMarker">{mapMarker}</span>
              <span className="suggestion">{suggestion}</span>
            </li>
          ))}
        </ul>
      );
    }
    return null;
  };

  return (
    <form
      className="hp_form"
      onSubmit={(e) => {
        e.preventDefault();
      }}
    >
      <div className="search">
        <div className="searchFilter" id="mainSearch">
          <input

            type="text"
            {...register("inputValue")} // This connects the input to react-hook-form
            onFocus={handleInputFocus}
            onBlur={handleInputBlur}
            placeholder="Enter the suburb or postcode"
          />
          {showFilterButton()}
        </div>
        {renderSuggestions()}
      </div>
      <input type="button" id="search" onClick={handleSubmitForm} />
      <label htmlFor="search">{element}</label>

      <Modal open={isOpen} onClose={() => setIsOpen(false)}>
        <div className="modal">
          <h2>Filters</h2>
          <div className="searchBar">
            <div className="textAndButton">
              <input
                type="text"
                {...register("inputValue")} // This connects the input to react-hook-form
                onFocus={handleInputFocus}
                onBlur={handleInputBlur}
                placeholder="Enter the suburb or postcode"
              />
              <input
                type="button"
                id="searchModal"
                onClick={handleSubmitForm}
              />
              <label htmlFor="search">Search</label>
            </div>
            {renderSuggestions()}
          </div>

          <div className="filterContainer">
            <h3 className="filterHeaders">Price Range</h3>


            <SliderRange
              {...register("priceRange")}
              name={"priceRange"}
              control={control}
              step={50}
              min={50}
              max={2000}
              minDistance={50}
            ></SliderRange>

            <div className="propertyType">
              <h3 className="filterHeaders">Property Types</h3>
              <div className="filterOptions">
                <div className="radioLabel">
                  <input
                    type="radio"
                    {...register("buildingType")}
                    name="buildingType"
                    value="apartment"
                    id="apartment"
                  ></input>
                  <label className="filterLabels" htmlFor="apartment">
                    Apartment
                  </label>
                </div>
                <div className="radioLabel">
                  <input
                    type="radio"
                    {...register("buildingType")}
                    name="buildingType"
                    value="house"
                    id="house"
                  ></input>
                  <label className="filterLabels" htmlFor="house">
                    House
                  </label>
                </div>
                <div className="radioLabel">
                  <input
                    type="radio"
                    {...register("buildingType")}
                    name="buildingType"
                    value="townhouse"
                    id="townhouse"
                  ></input>
                  <label className="filterLabels" htmlFor="townhouse">
                    Townhouse
                  </label>
                </div>
                <div className="radioLabel">
                  <input
                    type="radio"
                    {...register("buildingType")}
                    name="buildingType"
                    value="unit"
                    id="unit"
                  ></input>
                  <label className="filterLabels" htmlFor="unit">
                    Unit
                  </label>
                </div>
              </div>
            </div>
            <div className="numericalFilters">
              <h3 className="filterHeaders"> Bedrooms</h3>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bedrooms")}
                  name="bedrooms"
                  value="0"
                  id="bathroomsstudio"
                ></input>
                <label className="filterLabels" htmlFor="bathroomsstudio">
                  Studio+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bedrooms")}
                  name="bedrooms"
                  value="1"
                  id="bedrooms1+"
                ></input>
                <label className="filterLabels" htmlFor="bedrooms1+">
                  1+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bedrooms")}
                  name="bedrooms"
                  value="2"
                  id="bedrooms2+"
                ></input>
                <label className="filterLabels" htmlFor="bedrooms2+">
                  2+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bedrooms")}
                  name="bedrooms"
                  value="3"
                  id="bedrooms3+"
                ></input>
                <label className="filterLabels" htmlFor="bedrooms3+">
                  3+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bedrooms")}
                  name="bedrooms"
                  value="4"
                  id="bedrooms4+"
                ></input>
                <label className="filterLabels" htmlFor="bedrooms4+">
                  4+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bedrooms")}
                  name="bedrooms"
                  value="5"
                  id="bedrooms5+"
                ></input>
                <label className="filterLabels" htmlFor="bedrooms5+">
                  5+
                </label>
              </div>
            </div>
            <div className="numericalFilters">
              <h3 className="filterHeaders">Bathrooms</h3>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bathrooms")}
                  name="bathrooms"
                  value="1"
                  id="bathrooms1+"
                ></input>
                <label className="filterLabels" htmlFor="bathrooms1+">
                  1+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bathrooms")}
                  name="bathrooms"
                  value="2"
                  id="bathrooms2+"
                ></input>
                <label className="filterLabels" htmlFor="bathrooms2+">
                  2+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bathrooms")}
                  name="bathrooms"
                  value="3"
                  id="bathrooms3+"
                ></input>
                <label className="filterLabels" htmlFor="bathrooms3+">
                  3+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bathrooms")}
                  name="bathrooms"
                  value="4+"
                  id="bathrooms4+"
                ></input>
                <label className="filterLabels" htmlFor="bathrooms4+">
                  4+
                </label>
              </div>
              <div className="radioLabel">
                <input
                  type="radio"
                  {...register("bathrooms")}
                  name="bathrooms"
                  value="5"
                  id="bathrooms5+"
                ></input>
                <label className="filterLabels" htmlFor="bathrooms5+">
                  5+
                </label>
              </div>
            </div>
          </div>
        </div>
      </Modal>
    </form>
  );
}

export default AutoSuggest;
