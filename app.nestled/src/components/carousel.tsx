import { useCallback } from 'react'
import useEmblaCarousel from 'embla-carousel-react'
import { EmblaOptionsType } from 'embla-carousel'
import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";
import { faArrowLeft} from "@fortawesome/free-solid-svg-icons";
import { faArrowRight} from "@fortawesome/free-solid-svg-icons";
import './carousel.scss'

const arrowLeft = <FontAwesomeIcon icon={faArrowLeft} />
const arrowRight = <FontAwesomeIcon icon={faArrowRight} />

function EmblaCarousel() {
  const [emblaRef, emblaApi] = useEmblaCarousel({ loop: true })

  const scrollPrev = useCallback(() => {
    if (emblaApi) emblaApi.scrollPrev()
  }, [emblaApi])

  const scrollNext = useCallback(() => {
    if (emblaApi) emblaApi.scrollNext()
  }, [emblaApi])

  


  return (
    <div className="embla">
        <div className="embla__viewport" ref={emblaRef}>
            <div className="embla__container">
                <div className="embla__slide">
                    <div className="testimonial_section">
                        <img className="t_profile" src='src\assets\testimonial_1.jpg'></img>
                        <h3 className="t_name">Rachel Lane</h3>
                        <h4 className="t_title"></h4>
                        <h4 className="t_info">"Between work and travel, my time was minimal. Nestled's efficient alerts for matching properties and instant realtor responses were a game-changer. I found my perfect home without the usual hassle. A true time-saver!"</h4>
                    </div>
                </div>
                <div className="embla__slide">
                    <div className="testimonial_section">
                        <img className="t_profile" src="src\assets\testimonial_2.jpg"></img>
                        <h3 className="t_name">Jane Diaz</h3>
                        <h4 className="t_title"></h4>
                        <h4 className="t_info">"As a first-time buyer, I had so many questions. Nestled connected me with incredibly friendly realtors who gave speedy, clear answers. All my hesitations vanished. Made finding a home stress-free!"</h4></div>
                    </div>
                <div className="embla__slide">
                    <div className="testimonial_section">
                        <img className="t_profile" src='src\assets\testimonial_3.jpg'></img>
                        <h3 className="t_name">Anthony Roe</h3>
                        <h4 className="t_title"></h4>
                        <h4 className="t_info">"Relocating our family felt daunting. Nestled's precise property alerts and seamless contact with realtors meant we quickly found a home that fit every need. Couldn't have been easier!"</h4>
                    </div>
                </div>
            </div>
        </div>
        <div className='nextPrev'>
    <button className="embla__prev navigateArrow" onClick={scrollPrev}>
        {arrowLeft}
      </button>
      <button className="embla__next navigateArrow" onClick={scrollNext}>
        {arrowRight}
      </button>
      </div>
    </div>

  )
}

export default EmblaCarousel;