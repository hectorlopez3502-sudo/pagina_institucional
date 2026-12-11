import { useState, useEffect } from 'react';

export default function Inicio() {
    const [datos, setDatos] = useState(null);

    // Pedimos los datos a Laravel
    useEffect(() => {
        fetch('/api/inicio')
            .then((respuesta) => respuesta.json())
            .then((json) => setDatos(json));
    }, []);

    if (!datos) return <p className="text-center py-5">Cargando...</p>;

    return (
        <section id="inicio">
            <div className="portada" style={{ backgroundImage: `linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url(${datos.imagen})` }}>
                <div className="container text-center text-white">
                    <h1 className="fw-bold">{datos.nombre}</h1>
                    <p className="lead">{datos.lema}</p>
                    <a href="/oferta" target="_blank" className="btn btn-warning">Ver carreras</a>
                </div>
            </div>

            <div className="container text-center py-5">
                <h2 className="titulo">Bienvenidos</h2>
                <p>{datos.descripcion}</p>
            </div>
        </section>
    );
}
