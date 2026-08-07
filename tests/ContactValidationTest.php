<?php

declare(strict_types=1);

return [
    'Given_ValidContact_When_Validated_Then_NoErrors' => static function (): void {
        $resultado = validarContacto([
            'nombre' => '  Ana Pérez  ',
            'correo' => ' ana@example.com ',
            'asunto' => ' Consulta ',
            'comentario' => ' Deseo información. ',
        ]);

        assertSameValue([], $resultado['errores']);
        assertSameValue('Ana Pérez', $resultado['datos']['nombre']);
        assertSameValue('ana@example.com', $resultado['datos']['correo']);
    },
    'Given_BlankName_When_Validated_Then_ReturnsError' => static function (): void {
        $resultado = validarContacto([
            'nombre' => '   ',
            'correo' => 'ana@example.com',
            'asunto' => 'Consulta',
            'comentario' => 'Contenido válido',
        ]);

        assertArrayHasKeyValue('nombre', $resultado['errores']);
    },
    'Given_InvalidEmail_When_Validated_Then_ReturnsError' => static function (): void {
        $resultado = validarContacto([
            'nombre' => 'Ana',
            'correo' => 'correo-invalido',
            'asunto' => 'Consulta',
            'comentario' => 'Contenido válido',
        ]);

        assertArrayHasKeyValue('correo', $resultado['errores']);
    },
    'Given_LongSubject_When_Validated_Then_ReturnsError' => static function (): void {
        $resultado = validarContacto([
            'nombre' => 'Ana',
            'correo' => 'ana@example.com',
            'asunto' => str_repeat('a', 151),
            'comentario' => 'Contenido válido',
        ]);

        assertArrayHasKeyValue('asunto', $resultado['errores']);
    },
    'Given_BlankComment_When_Validated_Then_ReturnsError' => static function (): void {
        $resultado = validarContacto([
            'nombre' => 'Ana',
            'correo' => 'ana@example.com',
            'asunto' => 'Consulta',
            'comentario' => "  \t\n ",
        ]);

        assertArrayHasKeyValue('comentario', $resultado['errores']);
    },
    'Given_UnicodeWhitespace_When_Validated_Then_ReturnsRequiredErrors' => static function (): void {
        $espaciosUnicode = "\u{00A0}\u{2003}\u{FEFF}";
        $resultado = validarContacto([
            'nombre' => $espaciosUnicode,
            'correo' => 'ana@example.com',
            'asunto' => $espaciosUnicode,
            'comentario' => $espaciosUnicode,
        ]);

        assertArrayHasKeyValue('nombre', $resultado['errores']);
        assertArrayHasKeyValue('asunto', $resultado['errores']);
        assertArrayHasKeyValue('comentario', $resultado['errores']);
    },
    'Given_OverlongComment_When_Validated_Then_ReturnsError' => static function (): void {
        $resultado = validarContacto([
            'nombre' => 'Ana',
            'correo' => 'ana@example.com',
            'asunto' => 'Consulta',
            'comentario' => str_repeat('á', limiteComentario() + 1),
        ]);

        assertArrayHasKeyValue('comentario', $resultado['errores']);
    },
    'Given_OverlongContactFields_When_Validated_Then_ReturnErrors' => static function (): void {
        $resultado = validarContacto([
            'nombre' => str_repeat('n', 101),
            'correo' => str_repeat('a', 140) . '@example.com',
            'asunto' => str_repeat('a', 151),
            'comentario' => 'Contenido válido',
        ]);

        assertArrayHasKeyValue('nombre', $resultado['errores']);
        assertArrayHasKeyValue('correo', $resultado['errores']);
        assertArrayHasKeyValue('asunto', $resultado['errores']);
    },
    'Given_XssPayload_When_Escaped_Then_IsRenderedAsText' => static function (): void {
        $payload = '<script>alert(\'XSS\')</script><img src=x onerror="alert(\'XSS\')">';
        $escaped = e($payload);

        assertTrue(!str_contains($escaped, '<script>'));
        assertContainsValue('&lt;script&gt;', $escaped);
        assertContainsValue('&lt;img', $escaped);
    },
];
