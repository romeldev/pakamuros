export default {
    namespaced: true,

    state: {
        items: [],
        loadedData: false
    },

    getters: {

    },

    mutations: {
        SET_DATA: (state, data) => {


            state.loadedData = true
        },
    },

    actions: {
        getData({commit, state}) {
            if(state.loadedItems) return state.items
            return new Promise((resolve, reject) => {
                axios.get('/repo/main/maestras')
                .then( ({data}) => {
                    commit('SET_DATA', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('getData', error.message)
                    reject([])
                })
            })
        },

        medicosPorServicio({commit, state}, IdServicio) {
            return state.items.filter(medico => {
                return medico.Servicios.includes(IdServicio)
            })
        },

        medicosPorEspecialidad({commit, state}, IdEspecialidad) {
            return state.items.filter(medico => {
                return medico.Especialidades.includes(IdEspecialidad)
            })
        },

    },
}
