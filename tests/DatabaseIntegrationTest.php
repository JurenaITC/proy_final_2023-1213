<?php

declare(strict_types=1);

return [
    'Given_ProvidedDatabase_When_GetBooks_Then_Returns18' => static function (PDO $pdo): void {
        $libros = obtenerLibros($pdo);

        assertSameValue(18, count($libros));
        assertSameValue('But Is It User Friendly?', $libros[0]['titulo']);

        $sinPrecio = array_values(array_filter(
            $libros,
            static fn (array $libro): bool => $libro['id_titulo'] === 'MC3026'
        ));
        assertSameValue(1, count($sinPrecio));
        assertSameValue(null, $sinPrecio[0]['precio']);

        $sushi = array_values(array_filter(
            $libros,
            static fn (array $libro): bool => $libro['id_titulo'] === 'TC7777'
        ));
        assertSameValue(1, count($sushi));
        assertSameValue('Akiko Yokomoto, Burt Gringlesby', $sushi[0]['autores']);
    },
    'Given_ProvidedDatabase_When_GetAuthors_Then_Returns22' => static function (PDO $pdo): void {
        $autores = obtenerAutores($pdo);

        assertSameValue(22, count($autores));
        foreach ($autores as $autor) {
            assertSameValue(trim($autor['nombre']), $autor['nombre']);
            assertSameValue(trim($autor['apellido']), $autor['apellido']);
        }
    },
    'Given_OnlyFullGroupBy_When_GetBooks_Then_Returns18' => static function (PDO $pdo): void {
        $modoOriginal = (string) $pdo->query('SELECT @@SESSION.sql_mode')->fetchColumn();
        try {
            $pdo->exec("SET SESSION sql_mode = 'ONLY_FULL_GROUP_BY'");
            assertSameValue(18, count(obtenerLibros($pdo)));
        } finally {
            $pdo->exec('SET SESSION sql_mode = ' . $pdo->quote($modoOriginal));
        }
    },
    'Given_ValidContact_When_Saved_Then_RecordExists' => static function (PDO $pdo): void {
        $datos = [
            'nombre' => 'Prueba de integración',
            'correo' => 'integracion@example.com',
            'asunto' => "' OR 1=1 --",
            'comentario' => '<script>alert(\'XSS\')</script>',
        ];

        $pdo->beginTransaction();
        try {
            $antes = (int) $pdo->query('SELECT COUNT(*) FROM contacto')->fetchColumn();
            $id = guardarContacto($pdo, $datos);
            $despues = (int) $pdo->query('SELECT COUNT(*) FROM contacto')->fetchColumn();

            assertSameValue($antes + 1, $despues);
            $statement = $pdo->prepare(
                'SELECT nombre, correo, asunto, comentario FROM contacto WHERE id = :id'
            );
            $statement->execute(['id' => $id]);
            $guardado = $statement->fetch();

            assertSameValue($datos, $guardado);
        } finally {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    },
    'Given_TestDatabase_When_Inspected_Then_RequiredSchemaExists' => static function (PDO $pdo): void {
        $tablasEsperadas = [
            'autores',
            'biografias',
            'contacto',
            'derechos',
            'descuento',
            'detalle_venta',
            'fotografias',
            'publicadores',
            'tiendas',
            'titulo_autor',
            'titulos',
            'ventas',
        ];
        $tablas = $pdo->query(
            'SELECT table_name FROM information_schema.tables '
            . 'WHERE table_schema = DATABASE() ORDER BY BINARY table_name'
        )->fetchAll(PDO::FETCH_COLUMN);
        assertSameValue($tablasEsperadas, $tablas);

        $columnas = $pdo->query('SHOW COLUMNS FROM contacto')->fetchAll();
        assertSameValue(
            ['id', 'fecha', 'correo', 'nombre', 'asunto', 'comentario'],
            array_column($columnas, 'Field')
        );
        assertSameValue('auto_increment', $columnas[0]['Extra']);
        assertTrue(
            in_array(strtoupper((string) $columnas[1]['Default']), ['CURRENT_TIMESTAMP', 'CURRENT_TIMESTAMP()'], true),
            'La fecha debe usar CURRENT_TIMESTAMP como valor predeterminado.'
        );
    },
];
