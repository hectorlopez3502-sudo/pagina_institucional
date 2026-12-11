import { useState, useEffect } from 'react';

export default function Contacto() {
    const [datos, setDatos] = useState(null);

    // Pedimos los datos a Laravel
    useEffect(() => {
        fetch('/api/contacto')
            .then((respuesta) => respuesta.json())
            .then((json) => setDatos(json));
    }, []);

    if (!datos) return <p className="text-center py-5">Cargando...</p>;

    return (
        <section id="contacto" className="py-5">
            <div className="container text-center">
                <h2 className="titulo">Contacto</h2>
                <p><strong>Dirección:</strong> {datos.direccion}</p>
                <p><strong>Teléfono:</strong> {datos.telefono}</p>
                <p><strong>Correo:</strong> {datos.correo}</p>
            </div>
        </section>
    );
}
