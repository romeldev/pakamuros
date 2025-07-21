export default {
    namespaced: true,

    state: {
        medicos: [],
        servicios: [],
        especialidades: [],
        ordenesDx: [],
        subclasificacionesDx: [],
        puntosOrdenesMedicas: [],
        triajeValoresNormales: [],
        tiposTerapias: [],
        tiposEdad: [],
        tiposFinanciamiento: [],
        fuentesFinanciamiento: [],
        destinosAtencion: [],
        origenesAtencion: [],
        tiposServicios: [],
        tiposCondicionPaciente: [],
        condicionesAlta: [],
        funcionesBiologicas: [],
        tiposDocumentos: [],
        loadedData: false
    },

    getters: {

    },

    mutations: {
        SET_DATA: (state, data) => {
            state.medicos = data.medicos.map(medico => {
                return {
                    ...medico,
                    value: medico.IdMedico,
                    text: `${medico.ApellidoPaterno} ${medico.ApellidoMaterno} ${medico.Nombres}`
                    // text: `${medico.ApellidoPaterno} ${medico.ApellidoMaterno} ${medico.Nombres} ${medico.Colegiatura? '('+medico.Colegiatura+')': ''}`
                }
            }).sort((a, b) => {
                if (a.text < b.text) return -1
                if (a.text > b.text) return 1
                return 0
            })

            state.servicios = data.servicios.map(servicio => {
                return {
                    ...servicio,
                    value: servicio.IdServicio,
                    text: servicio.Nombre
                }
            }).sort((a, b) => {
                if (a.text < b.text) return -1
                if (a.text > b.text) return 1
                return 0
            })

            state.ordenesDx = data.ordenesDx.map(ordenDx => {
                return {
                    ...ordenDx,
                    value: ordenDx.IdOrdenDx,
                    text: ordenDx.Descripcion,
                }
            })

            state.subclasificacionesDx = data.subclasificacionesDx.map(subclasificacionDx => {
                return {
                    ...subclasificacionDx,
                    value: subclasificacionDx.IdSubclasificacionDx,
                    text: subclasificacionDx.Descripcion,
                }
            })

            state.especialidades = data.especialidades.map(especialidad => {
                return {
                    ...especialidad,
                    value: especialidad.IdEspecialidad,
                    text: especialidad.Nombre,
                }
            })

            state.puntosOrdenesMedicas = data.puntosOrdenesMedicas.map(item => {
                return {
                    ...item,
                    value: item.IdPuntoCarga,
                    text: item.Descripcion,
                }
            })

            state.tiposFinanciamiento = data.tiposFinanciamiento.map(item => {
                return {
                    ...item,
                    value: item.IdTipoFinanciamiento,
                    text: item.Descripcion,
                }
            })
            state.fuentesFinanciamiento = data.fuentesFinanciamiento.map(item => {
                return {
                    ...item,
                    value: item.IdFuenteFinanciamiento,
                    text: item.Descripcion,
                }
            })
            state.destinosAtencion = data.destinosAtencion.map(item => {
                return {
                    ...item,
                    value: item.IdDestinoAtencion,
                    text: item.Codigo + ' - ' + item.Descripcion,
                }
            })

            state.origenesAtencion = data.origenesAtencion.map(item => {
                return {
                    ...item,
                    value: item.IdOrigenAtencion,
                    text: item.Codigo + ' - ' + item.Descripcion,
                }
            })
            state.tiposServicios = data.tiposServicios.map(item => {
                return {
                    ...item,
                    value: item.IdTipoServicio,
                    text: item.IdTipoServicio + ' - ' + item.Descripcion,
                }
            })

            state.tiposCondicionPaciente = data.tiposCondicionPaciente.map(item => {
                return {
                    ...item,
                    value: item.IdTipoCondicionPaciente,
                    text: item.Descripcion,
                }
            })

            state.condicionesAlta = data.condicionesAlta.map(item => {
                return {
                    ...item,
                    value: item.IdCondicionAlta,
                    text: item.Descripcion,
                }
            })


            state.triajeValoresNormales = data.triajeValoresNormales
            state.funcionesBiologicas = data.funcionesBiologicas

            state.tiposEdad = data.tiposEdad
            state.labList = data.labList

            state.tiposDocumentos = data.tiposDocumentos.map(item => {
                return {
                    ...item,
                    value: item.IdDocIdentidad,
                    text: item.Descripcion,
                }
            })

            state.loadedData = true
        },
    },

    actions: {
        getData({ commit, state }) {
            if (state.loadedData) return false
            return new Promise((resolve, reject) => {
                axios.get('/repo/main/maestras')
                    .then(({ data }) => {
                        commit('SET_DATA', data)
                        resolve(data.data)
                    }, error => {
                        console.error('getData', error.message)
                        reject([])
                    })
            })
        },

        medicosPorTipoServicio({ commit, state }, IdTipoServicio) {
            const IdServiciosPorTipo = state.servicios.filter(servicio => servicio.IdTipoServicio == 2).map(servicio => servicio.IdServicio)

            return state.medicos.filter(medico => {
                return medico.Servicios.some(IdServicio => IdServiciosPorTipo.includes(IdServicio))
            })
        },

        serviciosPorTipo({ commit, state }, IdTipoServicio) {
            return state.servicios.filter(servicio => servicio.IdTipoServicio == IdTipoServicio)
        },


        medicosPorServicio({ commit, state }, IdServicio) {
            return state.medicos.filter(medico => {
                return medico.Servicios.includes(IdServicio)
            })
        },

        medicosPorEspecialidad({ commit, state }, IdEspecialidad) {
            return state.medicos
            return state.medicos.filter(medico => {
                return medico.Especialidades.includes(IdEspecialidad)
            })
        },

    },
}
