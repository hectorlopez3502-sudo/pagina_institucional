import { useState } from 'react';

export default function Navegacion() {
    const [abierto, setAbierto] = useState(false);
    const cerrar = () => setAbierto(false);

    return (
        <nav className="navbar navbar-expand-lg navbar-dark fixed-top barra">
            <div className="container">
                <a className="navbar-brand fw-bold" href="/#inicio">Gotitas del Saber</a>

                <button className="navbar-toggler" type="button" onClick={() => setAbierto(!abierto)} aria-label="Abrir menú">
                    <span className="navbar-toggler-icon"></span>
                </button>

                <div className={`collapse navbar-collapse ${abierto ? 'show' : ''}`}>
                    <div className="navbar-nav ms-auto">
                        <a className="nav-link" href="/#inicio" onClick={cerrar}>Inicio</a>
                        <a className="nav-link" href="/#institucional" onClick={cerrar}>Institucional</a>
                        <a className="nav-link" href="/oferta" target="_blank" onClick={cerrar}>Oferta Académica</a>
                        <a className="nav-link" href="/#galeria" onClick={cerrar}>Galería</a>
                        <a className="nav-link" href="/#contacto" onClick={cerrar}>Contacto</a>
                    </div>
                </div>
            </div>
        </nav>
    );
}
