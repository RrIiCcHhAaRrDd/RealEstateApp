import "./homePage.scss";
import HomepageForm from "../../components/form/homepage_form.tsx";
import NavBar from "../../components/nav.tsx";
import Footer from "../../components/footer.tsx";
import EnablaCarousel from "../../components/carousel.tsx";

function HomePage() {
  return (
    <div className="homePage">
      <div className="viewport_1">
        <NavBar></NavBar>

        <div id="image_container">
          <div className="home_center">
            <h1 className="home_welcome">
              Feather your perfect nest
              <br />
              Find a Home
            </h1>
            <HomepageForm></HomepageForm>
          </div>
        </div>
      </div>
      <div className="viewport_2">
        <div className="threeBarContainer">
          <div className="threeBar">
            <div className="birdBar">
              <img src="src\assets\bird_feather.png"></img>
              <h2>Ask the Experts</h2>
              <h3 className="barInfo">
                Trust in the experts with over 50 years of experience in Realty
              </h3>
            </div>
            <div className="birdBar">
              <img src="src\assets\birdTelescope.png"></img>
              <h2>Birds Eye View</h2>
              <h3 className="barInfo">
                Use our tools to search for properties to meet your criteria
              </h3>
            </div>
            <div className="birdBar">
              <img src="src\assets\bird_offer.png"></img>
              <h2>Make An Offer</h2>
              <h3 className="barInfo">Make an offer for your future home</h3>
            </div>
          </div>
        </div>
      </div>

      <div className="testimonials">
        <div className="testimonialTitle">
          <h2>Listen to our Customers Nestled in</h2>
        </div>

        <EnablaCarousel></EnablaCarousel>
      </div>
      <Footer></Footer>
    </div>
  );
}

export default HomePage;
