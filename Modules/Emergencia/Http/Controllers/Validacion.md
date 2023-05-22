# VALIDAR REGLAS CLIENTE

Si es paciente nuevo (IdPaciente=0)

    Calcular autogenerado del paciente y consulta la base de datos
    Si NN==0
        mensaje = Existe un paciente con el mismo numero de autogenerado HC: NroHistoriaClinica
    Sino
        mensaje = Existe un paciente con el mismo numero de autogenerado [NroHistoria Apellidos Nombres] HC: [NroHistoriaClinica]

    Si IdTipoNumeracion en (sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada)
        rs = mo_AdminAdmision.PacientesObtenerConElMismoNroHistoriaDefinitiva(oDOPaciente)

        si count(rs)>0
            mensaje = Existe un paciente con el mismo número de historia clínica [Apellidos Nombres]
    fin si

    NroDocumento: unico en base de datos considerando el IdDocIdentidad

    FichaFamiliar (ff1-ff2-ff3): es unica por paciente

Si el paciente exite
    NroDocumento: unico por paciente considerando IdDocIdentidad + IdPaciente

FechaNacimiento: formato fecha y menor a FechaRegistro
NroDocumento: obligatorio, ocho digitos si IdDocIdentidad=1 --DNI

IdCentroPoblado: obligatorio

si Edad < 18 y IdDocuIdentidad!=10 y (IdDocuIdentidad==8|9)
    NroHijo: requerido
    IdDocIdentidadTutor NroDocumentoTutor, NombresTutor y apellidosTutor: requerido
    NroDocumentoTutor: 8 digitos si IdDocIdentidadTutor == 1


si IdTipoGenHistoriaClinica = sghHistoriaDefinitivaManual
    IdNroHistoria > db_UltimoNroHistoriaGenerado + 1
        mensaje = Numero de Historia Ingresado no puede ser mayor que

# VALIDAR EDAD MAXIMA Y SEXO SEGUN SERVICIO


