import { useState, useEffect } from 'react';

export default function Institucional() {
    const [datos, setDatos] = useState(null);

    // Pedimos los datos a Laravel
    useEffect(() => {
        fetch('/api/institucional')
            .then((respuesta) => respuesta.json())
            .then((json) => setDatos(json));
    }, []);

    if (!datos) return <p className="text-center py-5">Cargando...</p>;

    return (
        <section id="institucional" className="py-5 bg-light">
            <div className="container">
                <h2 className="titulo text-center">Nuestra Institución</h2>

                <div className="row g-4">
                    <div className="col-md-4">
                        <div className="card h-100">
                            <div className="card-body">
                                <h4>Misión</h4>
                                <p>{datos.mision}</p>
                            </div>
                        </div>
                    </div>
                    <div className="col-md-4">
                        <div className="card h-100">
                            <div className="card-body">
                                <h4>Visión</h4>
                                <p>{datos.vision}</p>
                            </div>
                        </div>
                    </div>
                    <div className="col-md-4">
                        <div className="card h-100">
                            <div className="card-body">
                                <h4>Historia</h4>
                                <p>{datos.historia}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}
