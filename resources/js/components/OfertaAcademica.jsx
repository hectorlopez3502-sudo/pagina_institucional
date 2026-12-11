import { useState, useEffect } from 'react';

export default function OfertaAcademica() {
    const [carreras, setCarreras] = useState(null);

    // Pedimos los datos a Laravel
    useEffect(() => {
        fetch('/api/carreras')
            .then((respuesta) => respuesta.json())
            .then((json) => setCarreras(json));
    }, []);

    if (!carreras) return <p className="text-center py-5">Cargando...</p>;

    return (
        <section id="oferta" className="py-5">
            <div className="container">
                <h2 className="titulo text-center">Oferta Académica</h2>

                <div className="row g-4">
                    {carreras.map((carrera) => (
                        <div className="col-md-6 col-lg-4" key={carrera.id}>
                            <div className="card h-100">
                                <img src={carrera.imagen} className="card-img-top foto" alt={carrera.nombre} />
                                <div className="card-body">
                                    <h5>{carrera.nombre}</h5>
                                    <p>{carrera.descripcion}</p>
                                    <small className="text-muted">Duración: {carrera.duracion}</small>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
