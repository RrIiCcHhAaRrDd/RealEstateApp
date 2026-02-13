import "./nav.scss";
import { Link } from "react-router-dom";

function NavBar() {
  return (
    <nav>
      <a className="logo" href="/">
        <img src="src\assets\nestlogo.PNG" alt="logo" />
        
      </a>
      <div className="navLinks">
        <Link to="/">Home</Link>
        <Link to="/about">About</Link> 
        <Link to="/contact">Contact</Link>
        <Link to="/agents">Agents</Link>
      </div>
    </nav>
  );
}

export default NavBar;
