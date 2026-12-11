<?php

namespace App\Services;

// Aqui esta la informacion de la pagina.
// No usamos base de datos, solo arreglos.
class InformacionInstitucional
{
    public function inicio(): array
    {
        return [
            'nombre'      => 'Instituto Gotitas del Saber',
            'lema'        => 'Formando profesionales con valores y visión de futuro',
            'descripcion' => 'Somos una institución de educación superior dedicada a la formación técnica y tecnológica. '
                . 'Contamos con docentes capacitados, laboratorios equipados y convenios con empresas de la región '
                . 'para que nuestros estudiantes realicen sus prácticas preprofesionales.',
            'imagen'      => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&crop=faces&w=1600&h=900&q=80',
        ];
    }

    public function institucional(): array
    {
        return [
            'mision'   => 'Formar tecnólogos competentes, éticos y comprometidos con el desarrollo de la sociedad, '
                . 'a través de una educación de calidad basada en la práctica y la vinculación con la comunidad.',
            'vision'   => 'Ser al año 2030 un instituto referente a nivel nacional en la formación técnica y tecnológica, '
                . 'reconocido por la calidad de sus graduados.',
            'historia' => 'El instituto fue fundado en 2004 con dos carreras y 120 estudiantes. En 2010 se inauguró '
                . 'el campus propio y en 2016 se obtuvo la acreditación institucional. Hoy contamos con seis carreras '
                . 'y convenios con empresas para las prácticas de nuestros estudiantes.',
        ];
    }

    public function carreras(): array
    {
        return [
            [
                'id'          => 1,
                'nombre'      => 'Desarrollo de Software',
                'duracion'    => '5 semestres',
                'descripcion' => 'Aprende a diseñar y programar aplicaciones web, móviles y de escritorio usando metodologías ágiles.',
                'imagen'      => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&crop=faces&w=800&h=500&q=80',
            ],
            [
                'id'          => 2,
                'nombre'      => 'Redes y Telecomunicaciones',
                'duracion'    => '5 semestres',
                'descripcion' => 'Instalación, configuración y administración de redes de datos, servidores y sistemas de comunicación.',
                'imagen'      => 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&crop=faces&w=800&h=500&q=80',
            ],
            [
                'id'          => 3,
                'nombre'      => 'Administración de Empresas',
                'duracion'    => '5 semestres',
                'descripcion' => 'Gestión de recursos, contabilidad, talento humano y emprendimiento para pequeñas y medianas empresas.',
                'imagen'      => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&crop=faces&w=800&h=500&q=80',
            ],
            [
                'id'          => 4,
                'nombre'      => 'Electricidad Industrial',
                'duracion'    => '6 semestres',
                'descripcion' => 'Diseño e instalación de sistemas eléctricos, mantenimiento de motores y automatización básica.',
                'imagen'      => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&crop=faces&w=800&h=500&q=80',
            ],
            [
                'id'          => 5,
                'nombre'      => 'Contabilidad y Auditoría',
                'duracion'    => '5 semestres',
                'descripcion' => 'Registro contable, declaraciones tributarias, control interno y auditoría financiera.',
                'imagen'      => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&crop=faces&w=800&h=500&q=80',
            ],
            [
                'id'          => 6,
                'nombre'      => 'Enfermería',
                'duracion'    => '6 semestres',
                'descripcion' => 'Atención básica de pacientes, primeros auxilios y apoyo en centros de salud públicos y privados.',
                'imagen'      => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&crop=faces&w=800&h=500&q=80',
            ],
        ];
    }

    public function galeria(): array
    {
        return [
            ['titulo' => 'Campus principal',        'imagen' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&crop=faces&w=800&h=500&q=80'],
            ['titulo' => 'Biblioteca',              'imagen' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&crop=faces&w=800&h=500&q=80'],
            ['titulo' => 'Clases en aula',          'imagen' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&crop=faces&w=800&h=500&q=80'],
            ['titulo' => 'Trabajo en grupo',        'imagen' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&crop=faces&w=800&h=500&q=80'],
            ['titulo' => 'Laboratorio',             'imagen' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&crop=faces&w=800&h=500&q=80'],
            ['titulo' => 'Ceremonia de graduación', 'imagen' => 'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&crop=faces&w=800&h=500&q=80'],
        ];
    }

    public function contacto(): array
    {
        return [
            'direccion' => 'Av. Amazonas N34-120 y Naciones Unidas, Quito',
            'telefono'  => '(02) 245-6789',
            'correo'    => 'admisiones@gotitasdelsaber.edu.ec',
        ];
    }
}
