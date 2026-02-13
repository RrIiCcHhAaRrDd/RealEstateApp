import React from "react";
import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";
import { faXmark } from "@fortawesome/free-solid-svg-icons";


const exitSymbol = <FontAwesomeIcon icon={faXmark as any} />


interface ModalProps {
  children: React.ReactNode; // React.ReactNode covers all valid renderable types: elements, strings, numbers, fragments, etc.
  // Add other props here, e.g., onClose: () => void;
  open: boolean;
  onClose: () => void;
}

function Modal({ open, children, onClose }: ModalProps) {
  if (!open) return null;

  return (
    <div className="modalStyle">
      <div className="modalForm">
        
        <button onClick={onClose}>{exitSymbol}</button>
        {children}
      </div>
    </div>
  );
}

export default Modal;
