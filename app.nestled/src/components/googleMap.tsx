import { useState, useEffect } from 'react';

function GoogleMap({ address, suburb }: { address: string; suburb: string }) {
  const [src, setSrc] = useState<string | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);


  const fullAddress = `${address},${suburb}`;

  const apiKey = import.meta.env.VITE_GOOGLE_MAPS_API_KEY;

  useEffect(() => {
    let isMounted = true;
    const url = `https://maps.googleapis.com/maps/api/staticmap?center=${encodeURIComponent(fullAddress)}&zoom=17&size=600x600&markers=color:red%7C${encodeURIComponent(fullAddress)}&key=${apiKey}`;


    async function fetchMap() {
      try {
        const response = await fetch(url);
        if (!response.ok) throw new Error(`Status: ${response.status}`);

        const blob = await response.blob();
        const objectURL: string = URL.createObjectURL(blob);

        if (isMounted) {
          setSrc(objectURL);
          setLoading(false);
        }
      } catch (error) {
        if (error instanceof Error) {
          if (isMounted) { // only update error message if component is still mounted
            setError(error.message);
            setLoading(false);
          }
        }
      }
    }

    fetchMap();

    // Cleanup: revoke URL to avoid memory leaks
    return () => {
      isMounted = false;
      if (src) URL.revokeObjectURL(src);
    };
  }, [address]);

  if (loading) return <div>Loading...</div>;
  if (error) return <div>Error: {error}</div>;
  if (!src) return <div>Map not available</div>;


  return <img src={src} alt="Google Map" />;
}

export default GoogleMap;