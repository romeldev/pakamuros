El segmento ISA (Interchange Control Header) es el primer segmento obligatorio en cualquier documento EDI X12. Su estructura es estrictamente de 16 elementos, de longitud fija o separados por delimitadores (* por defecto), y nunca puede faltar ni alterarse el orden.

| Pos | Campo | Longitud fija | Descripción breve                                                     |
| --- | ----- | ------------- | --------------------------------------------------------------------- |
| 01  | ISA01 | 2             | **Authorization Information Qualifier** (ej. `00` = sin autorización) |
| 02  | ISA02 | 10            | **Authorization Information** (espacios si no se usa)                 |
| 03  | ISA03 | 2             | **Security Information Qualifier** (ej. `00`)                         |
| 04  | ISA04 | 10            | **Security Information**                                              |
| 05  | ISA05 | 2             | **Interchange ID Qualifier (Sender)** (ej. `ZZ`)                      |
| 06  | ISA06 | 15            | **Interchange Sender ID**                                             |
| 07  | ISA07 | 2             | **Interchange ID Qualifier (Receiver)** (ej. `ZZ`)                    |
| 08  | ISA08 | 15            | **Interchange Receiver ID**                                           |
| 09  | ISA09 | 6             | **Date** (formato `YYMMDD`)                                           |
| 10  | ISA10 | 4             | **Time** (formato `HHMM`)                                             |
| 11  | ISA11 | 1             | **Repetition Separator** (ej. `^`)                                    |
| 12  | ISA12 | 5             | **Interchange Control Version** (ej. `00501`)                         |
| 13  | ISA13 | 9             | **Interchange Control Number** (único por envío)                      |
| 14  | ISA14 | 1             | **Acknowledgment Requested** (`0` = No, `1` = Sí)                     |
| 15  | ISA15 | 1             | **Usage Indicator** (`T` = Test, `P` = Production)                    |
| 16  | ISA16 | 1             | **Component Element Separator** (ej. `:`)                             |
