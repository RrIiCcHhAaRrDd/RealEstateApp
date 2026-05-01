import "../layout.scss";
import "../App.scss";
import HomePage from "../pages/Home/homePage.tsx";
import AgentsPage from '../pages/Agents/agentsPage.tsx'
import AboutPage from '../pages/About/aboutPage.tsx'
import ContactPage from '../pages/Contact/contactsPage.tsx'
import ResultsPage from '../pages/Results/resultsPage.tsx'
import NotFound from "../pages/NotFound/notFound.tsx";
import PropertyViewer from "../pages/PropertyView/propertyView.tsx";

import {
  createBrowserRouter,
  RouterProvider,
  //Route,
  //Link,
} from "react-router-dom";



function App() {

  const router = createBrowserRouter([
    {
      path: "/",
      element: <HomePage />,
      errorElement: <NotFound />
    },
    {
      path: "/about",
      element: <AboutPage />
    },
    {
      path: "/agents",
      element: <AgentsPage />
    },
    {
      path: "/contact",
      element: <ContactPage />
    },
    {
      path: "/results",
      element: <ResultsPage />
    },
    {
      path: "/properties/:id/:slug",
      element: <PropertyViewer />
    }
  ]);

  return (

    <RouterProvider router={router} />
  );
}

export default App;
