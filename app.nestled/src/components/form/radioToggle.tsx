import { ChangeEvent, useState } from "react";
import './radioToggle.scss'

function RadioToggle() {
    const [propertyType, setPropertyType] = useState("buy");// place both data and function into autosuggestcomp so available to fetch
  
    const handleChange = (event: ChangeEvent<HTMLInputElement>) => { //cannot leave event undefined:ChangeEvent: This is a specific type in React that represents a change event that occurs on an HTML element.<HTMLInputElement>: This is a generic type parameter. It narrows down the ChangeEvent to specifically target events originating from an <input> HTML element. This means TypeScript expects event.target within this function to be an HTMLInputElement (or something compatible with it).
      setPropertyType(event.target.value);
    };
  
    return (
      <div className="radio_buttons">
        <input
          type="radio"
          id="buy"
          name="property_type"
          value="buy"
          checked={propertyType === "buy"}
          onChange={handleChange}
        />
        <label htmlFor="buy" className="rent_buy_options">
          Buy
        </label>
        <input
          type="radio"
          id="rent"
          name="property_type"
          value="rent"
          checked={propertyType === "rent"}
          onChange={handleChange}
        />
        <label htmlFor="rent" className="rent_buy_options">
          Rent
        </label>
      </div>
    );
  }

  export default RadioToggle