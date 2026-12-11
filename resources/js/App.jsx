import { useEffect } from 'react';
import Navegacion from './components/Navegacion';
import Inicio from './components/Inicio';
import Institucional from './components/Institucional';
import OfertaAcademica from './components/OfertaAcademica';
import Galeria from './components/Galeria';
import Contacto from './components/Contacto';

export default function App() {
    // Si venimos desde otra pagina se baja hasta esa seccion
    useEffect(() => {
        setTimeout(() => {
            const seccion = document.getElementById(window.location.hash.replace('#', ''));
            if (seccion) {
                seccion.scrollIntoView();
            }
        }, 1500);
    }, []);

    // Si la direccion es /oferta solo se muestra la oferta academica
    if (window.location.pathname === '/oferta') {
        return (
            <div className="pt-5">
                <Navegacion />
                <OfertaAcademica />
            </div>
        );
    }

    // Pagina principal
    return (
        <div>
            <Navegacion />
            <Inicio />
            <Institucional />
            <Galeria />
            <Contacto />
        </div>
    );
}
