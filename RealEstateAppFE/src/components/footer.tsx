//import { Link } from "react-router-dom";
import "./footer.scss";

function Footer() {
  return (
    <footer>
      <div className="footerA">
        <a href="/" className="logoFooterA">
          <img src="src\assets\nestLogo.png" className="logoFooterImg"></img>
        </a>
        <div className="socialsIcons">
          <a className="socialA" id="facebook" href="">
            <img className="socialIcon" id="facebookIcon" src="src\assets\facebook.png"></img>
          </a>
          <a className="socialA" id="instagram" href="">
            <img className="socialIcon" id="instagramIcon" src="src\assets\instagram.png"></img>
          </a>
          <a className="socialA" id="twitter" href="">
            <img className="socialIcon" id="twitterIcon" src="src\assets\twitter.png"></img>
          </a>
          <a className="socialA" id="youtube" href="">
            <img className="socialIcon" id="youtubeIcon" src="src\assets\youtube.png"></img>
          </a>
        </div>
        <div className="footerLinks">
          <div className="columnList">
            <h4>SEARCH BY SUBURB</h4>
            <ul>
              <li>
                <a className="footerLinkColumn" href="#">
                  Northern Suburbs
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Eastern Suburbs
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Southern Suburbs
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Western Suburbs
                </a>
              </li>
            </ul>
          </div>
          <div className="columnList">
            <h4>POPULAR SEARCHES</h4>
            <ul>
              <li>
                <a className="footerLinkColumn" href="#">
                  Apartments for Sale
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Townhouses for Rent
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Cheap Apartments for Sale
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Houses for Sale
                </a>
              </li>
            </ul>
          </div>
          <div className="columnList">
            <h4>OUR COMPANY</h4>
            <ul>
              <li>
                <a className="footerLinkColumn" href="#">
                  About Us
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Privacy Policy
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Terms of Services
                </a>
              </li>
              <li>
                <a className="footerLinkColumn" href="#">
                  Contact Nestled
                </a>
              </li>
            </ul>
          </div>
          
        
        </div>

        <div className="footerLegal">
          © 2025 Nestled Group Inc. All rights reserved. <a>Terms of Service</a>, <a>Privacy Policy</a> and <a>MLS Disclosures</a>.
          </div>
      </div>
    </footer>
  );
}

export default Footer;
