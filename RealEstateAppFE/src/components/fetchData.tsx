
const fetchData = async (url: string, setApiData: (arg0: any) => void) => {

  let result = {};
  try {
    console.log(`this is entered fetch url ${url}`)
    const response = await fetch(url, {method: "GET", headers: {"Content-Type": "application/json", Accept: "application/json"},
    });
    //Check if the response is successful
    if (!response.ok) throw new Error (`HTTP error! status : ${response.status}`);

    let result = await response.json();
    setApiData(result);
    console.log(result);
    return result.data;
  } catch (error) {
    console.error("Error fetching data:", error);
    console.log(result);
  }
  
};

export { fetchData };

// onClick => setURL => useEffect => fetch=> ApiURL will be the trigger
