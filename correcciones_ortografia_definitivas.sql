-- Correcciones ortográficas del diccionario.
-- No modifica palabras en náhuatl ni elimina registros.

START TRANSACTION;

UPDATE diccionario SET
    traduccion_espanol = CASE id
        WHEN 13 THEN 'árbol'
        WHEN 27 THEN 'águila'
        WHEN 29 THEN 'pájaro'
        WHEN 37 THEN 'chapulín'
        WHEN 48 THEN 'maíz'
        WHEN 54 THEN 'plátano'
        WHEN 59 THEN 'corazón'
        WHEN 72 THEN 'café'
        WHEN 91 THEN 'niño'
        WHEN 99 THEN 'pequeño'
        WHEN 130 THEN 'colibrí'
        WHEN 131 THEN 'búho'
        WHEN 134 THEN 'ratón'
        WHEN 160 THEN 'plátano'
        WHEN 221 THEN 'Buenos días'
        WHEN 224 THEN '¿Cómo estás?'
        WHEN 225 THEN 'Muchas gracias'
        WHEN 227 THEN 'Que tengas buen día'
        WHEN 230 THEN 'Hola, ¿cómo estás?'
        WHEN 239 THEN 'Ayúdame por favor'
        WHEN 241 THEN 'Está bien'
        WHEN 243 THEN 'Sí'
        WHEN 244 THEN '¿De dónde vienes?'
        WHEN 251 THEN '¿Cómo te llamas?'
        ELSE traduccion_espanol
    END
WHERE id IN (
    13,27,29,37,48,54,59,72,91,99,130,131,134,160,
    221,224,225,227,230,239,241,243,244,251
);

UPDATE diccionario SET
    descripcion = CASE id
        WHEN 13 THEN 'Elemento natural: árbol.'
        WHEN 23 THEN 'Animal doméstico: perro.'
        WHEN 27 THEN 'Ave rapaz: águila.'
        WHEN 29 THEN 'Ave o pájaro.'
        WHEN 37 THEN 'Insecto: chapulín.'
        WHEN 48 THEN 'Alimento: maíz.'
        WHEN 54 THEN 'Fruta: plátano.'
        WHEN 59 THEN 'Parte del cuerpo; también uso figurado.'
        WHEN 72 THEN 'Color café; referencia ilustrativa.'
        WHEN 78 THEN 'Expresión de agradecimiento.'
        WHEN 80 THEN 'Negación.'
        WHEN 91 THEN 'Persona: niño o noble, según contexto.'
        WHEN 94 THEN 'Número: cinco; forma ilustrativa.'
        WHEN 99 THEN 'Adjetivo: pequeño; uso ilustrativo.'
        WHEN 130 THEN 'Ave: colibrí.'
        WHEN 131 THEN 'Ave nocturna: búho.'
        WHEN 134 THEN 'Animal pequeño: ratón.'
        WHEN 160 THEN 'Fruta: plátano.'
        WHEN 198 THEN 'Emoción: enojo; forma ilustrativa.'
        WHEN 203 THEN 'Negación.'
        WHEN 221 THEN 'Saludo por la mañana o durante el día.'
        WHEN 224 THEN 'Pregunta informal sobre cómo se encuentra alguien.'
        WHEN 225 THEN 'Expresión de agradecimiento.'
        WHEN 227 THEN 'Deseo de un buen día.'
        WHEN 228 THEN 'Deseo de una buena noche; forma ilustrativa.'
        WHEN 230 THEN 'Saludo y pregunta informal; forma ilustrativa.'
        WHEN 231 THEN 'Despedida para el día siguiente; forma ilustrativa.'
        WHEN 232 THEN 'Expresión de despedida; forma ilustrativa.'
        WHEN 234 THEN 'Expresión relacionada con sonreír; forma ilustrativa.'
        WHEN 236 THEN 'Despedida; forma ilustrativa.'
        WHEN 237 THEN 'Despedida con agradecimiento.'
        WHEN 238 THEN 'Expresión de agradecimiento; forma ilustrativa.'
        WHEN 239 THEN 'Solicitud de ayuda; forma ilustrativa.'
        WHEN 241 THEN 'Expresión de aprobación; forma ilustrativa.'
        WHEN 242 THEN 'Negación.'
        WHEN 243 THEN 'Afirmación.'
        WHEN 244 THEN 'Pregunta sobre procedencia; forma ilustrativa.'
        WHEN 245 THEN 'Expresión de ubicación; forma ilustrativa.'
        WHEN 247 THEN 'Expresión temporal; forma ilustrativa.'
        WHEN 248 THEN 'Respuesta afirmativa; forma ilustrativa.'
        WHEN 249 THEN 'Expresión negativa; forma ilustrativa.'
        WHEN 251 THEN 'Pregunta por el nombre; forma ilustrativa.'
        WHEN 252 THEN 'Expresión para decir el nombre; forma ilustrativa.'
        ELSE descripcion
    END
WHERE id IN (
    10,12,13,16,23,27,29,37,48,54,59,72,78,80,83,87,88,91,94,99,115,116,123,125,130,131,
    134,136,143,160,163,198,203,221,224,225,227,228,230,231,232,234,
    236,237,238,239,241,242,243,244,245,247,248,249,251,252
);

UPDATE diccionario SET traduccion_espanol = CASE id
    WHEN 234 THEN 'Sonríe'
    WHEN 236 THEN 'Adiós'
    WHEN 245 THEN 'Estoy aquí'
    WHEN 247 THEN 'Durante el día'
    WHEN 248 THEN 'Sí, bien'
    WHEN 249 THEN 'No está bien'
    ELSE traduccion_espanol
END
WHERE id IN (234,236,245,247,248,249);
UPDATE diccionario SET
    traduccion_espanol = CASE id
        WHEN 16 THEN 'bastón'
        WHEN 83 THEN 'después'
        WHEN 87 THEN 'tú'
        WHEN 88 THEN 'él'
        WHEN 115 THEN 'allá'
        WHEN 116 THEN 'aquí'
        WHEN 163 THEN 'capulín'
        ELSE traduccion_espanol
    END
WHERE id IN (16,83,87,88,115,116,163);

UPDATE diccionario SET
    descripcion = CASE id
        WHEN 10 THEN 'Objeto: cuerda o cordón.'
        WHEN 12 THEN 'Material u objeto metálico.'
        WHEN 59 THEN 'Parte del cuerpo; también uso figurado.'
        WHEN 87 THEN 'Pronombre personal: tú.'
        WHEN 88 THEN 'Pronombre personal: él o ella.'
        WHEN 123 THEN 'Animal doméstico: gato.'
        WHEN 125 THEN 'Animal doméstico: caballo; forma ilustrativa.'
        WHEN 136 THEN 'Animal: tlacuache; palabra de origen náhuatl.'
        WHEN 143 THEN 'Alimento: tortilla; término de origen náhuatl.'
        WHEN 163 THEN 'Fruta: capulín.'
        ELSE descripcion
    END
WHERE id IN (10,12,59,87,88,123,125,136,143,163);
UPDATE diccionario SET
    descripcion = CASE id
        WHEN 41 THEN 'Animal pequeño: gusano.'
        WHEN 42 THEN 'Animal doméstico: vaca.'
        WHEN 110 THEN 'Verbo o partícula según contexto.'
        WHEN 117 THEN 'Preposición o expresión locativa.'
        WHEN 149 THEN 'Alimento: maíz.'
        ELSE descripcion
    END
WHERE id IN (41,42,110,117,149);

UPDATE diccionario
SET traduccion_espanol = 'maíz'
WHERE id = 149;
UPDATE diccionario SET
    descripcion = CASE id
        WHEN 62 THEN 'Alimento preparado con maíz.'
        WHEN 127 THEN 'Animal doméstico: perro; variante.'
        WHEN 128 THEN 'Ave doméstica: gallina.'
        WHEN 129 THEN 'Ave doméstica: guajolote.'
        WHEN 226 THEN 'Expresión de agradecimiento.'
        ELSE descripcion
    END
WHERE id IN (62,127,128,129,226);

UPDATE diccionario SET
    traduccion_espanol = CASE id
        WHEN 195 THEN 'aquí'
        WHEN 196 THEN 'allá'
        WHEN 206 THEN 'tú'
        WHEN 207 THEN 'él'
        ELSE traduccion_espanol
    END
WHERE id IN (195,196,206,207);
UPDATE diccionario SET
    descripcion = CASE id
        WHEN 195 THEN 'Palabra de ubicación: aquí.'
        WHEN 196 THEN 'Palabra de ubicación: allá.'
        WHEN 206 THEN 'Pronombre: tú.'
        WHEN 207 THEN 'Pronombre: él o ella.'
        ELSE descripcion
    END
WHERE id IN (195,196,206,207);
-- Mostrar los registros corregidos antes de confirmar.
SELECT id, palabra_nahuatl, traduccion_espanol, descripcion
FROM diccionario
WHERE id IN (
10,12,13,16,23,27,29,37,41,42,48,54,59,62,72,78,80,
83,87,88,91,94,99,110,115,116,117,123,125,127,128,129,
130,131,134,136,143,149,160,163,195,196,198,203,206,207,
221,224,225,226,227,228,230,231,232,234,236,237,238,
239,241,242,243,244,245,247,248,249,251,252
)
ORDER BY id;

COMMIT;