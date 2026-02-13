import { useEffect } from "react";

const setApiUrlFn = (inputValue:string, priceMin: number, priceMax: number, bedrooms: number, bathrooms: number, setApiUrl: (arg0: string) => any ) => {

useEffect(() => {

    const queryParams = [];
    let queryString = ""
    let baseURL = "http://127.0.0.1:8000/api/properties"

      
    if (inputValue) {
      queryParams.push(`address=${inputValue}`);
    }
    if (priceMin) {
      queryParams.push(`priceMin=${priceMin}`);
    }
    if (priceMax) {
      queryParams.push(`priceMax=${priceMax})`);
    }
    if (bedrooms) {
      queryParams.push(`bedrooms=${bedrooms}`);
    }
    if (bathrooms) {
      queryParams.push(`bathrooms=${bathrooms}`);
    }

    queryString =  queryParams.length > 0 ? `?${queryParams.join("&")}` : ""
    
    return(
    baseURL = baseURL + queryString,
    setApiUrl(baseURL),
    console.log(`this is setApiUrlFn ${baseURL}`)
    
    )
   
}, 
[inputValue, priceMin, priceMax, bedrooms, bathrooms])

}


export {setApiUrlFn} 