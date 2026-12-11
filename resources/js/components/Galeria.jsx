import { useState, useEffect } from 'react';

export default function Galeria() {
    const [fotos, setFotos] = useState(null);

    // Pedimos los datos a Laravel
    useEffect(() => {
        fetch('/api/galeria')
            .then((respuesta) => respuesta.json())
            .then((json) => setFotos(json));
    }, []);

    if (!fotos) return <p className="text-center py-5">Cargando...</p>;

    return (
        <section id="galeria" className="py-5 bg-light">
            <div className="container">
                <h2 className="titulo text-center">Galería</h2>

                <div className="row g-3">
                    {fotos.map((foto) => (
                        <div className="col-6 col-md-4" key={foto.titulo}>
                            <img src={foto.imagen} className="foto rounded" alt={foto.titulo} />
                            <p className="text-center mt-1">{foto.titulo}</p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
