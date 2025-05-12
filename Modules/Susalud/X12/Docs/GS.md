Este es un segmento GS (Functional Group Header), que marca el inicio de un grupo funcional dentro de una transmisión EDI.

| Pos | Campo  | Nombre                                   | Valor             | Descripción                                                                            |
| --- | ------ | ---------------------------------------- | ----------------- | -------------------------------------------------------------------------------------- |
| 1   | `GS01` | **Functional Identifier Code**           | `HB`              | Tipo de transacción. `HB` = **Health Care Claim Response (271)** (respuesta a una 270) |
| 2   | `GS02` | **Application Sender Code**              | `00004210       ` | Código del emisor del grupo (15 caracteres, alineado a la izquierda)                   |
| 3   | `GS03` | **Application Receiver Code**            | `SUSALUD        ` | Código del receptor del grupo (también de 15 caracteres)                               |
| 4   | `GS04` | **Date**                                 | `20250508`        | Fecha de creación del grupo: 8 dígitos (YYYYMMDD)                                      |
| 5   | `GS05` | **Time**                                 | `150544  `        | Hora de creación del grupo: formato `HHMMSS` o `HHMM` (rellenado a la derecha)         |
| 6   | `GS06` | **Group Control Number**                 | `032430886`       | Identificador único del grupo. Debe coincidir con `GE02` al final del grupo            |
| 7   | `GS07` | **Responsible Agency Code**              | `X `              | Normalmente `X` = ANSI X12. El espacio al final es padding                             |
| 8   | `GS08` | **Version / Release / Industry ID Code** | `00501       `    | Versión del estándar X12 usado. Aquí: **00501** = versión HIPAA 5010                   |
