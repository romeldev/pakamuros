// store/modules/escalas.js
export default {
    namespaced: true,

    state: {
        escalasList: [], // Lista de escalas
        subescalasList: [], // Lista de subescalas
        camposList: {}, // Campos por subescala
        valoresCampoList: {}, // Valores por campo
        loadedData: false, // Indica si los datos ya se cargaron
    },

    mutations: {
        // Mutación para establecer las escalas
        SET_ESCALAS: (state, escalas) => {
            // Verifica si `escalas` es un array antes de mapear
            if (Array.isArray(escalas)) {
                state.escalasList = escalas.map(item => ({
                    ...item,
                    value: item.Id,
                    // text: item.Descripcion,
                    text: `${item.Id} - ${item.Descripcion}`, // Concatena Id y Descripcion
                }));
            } else {
                console.error('SET_ESCALAS: escalas no es un array', escalas);
                state.escalasList = []; // Asigna un array vacío como valor por defecto
            }
        },

        // Mutación para establecer las subescalas
        SET_SUBESCALAS: (state, subescalas) => {
            state.subescalasList = subescalas.map(item => ({
                ...item,
                value: item.IdSubescala,
                text: item.Descripcion,
            }));
        },

        // Mutación para establecer los campos
        SET_CAMPOS: (state, campos) => {
            if (!campos || typeof campos !== 'object') {
                console.error('❌ camposList no es un objeto válido:', campos);
                return;
            }

            let camposArray = Object.values(campos).flat(); // 🔹 Convierte el objeto en un array de campos

            state.camposList = camposArray.reduce((acc, campo) => {
                if (!acc[campo.Idsubescala]) {
                    acc[campo.Idsubescala] = [];
                }
                acc[campo.Idsubescala].push({
                    ...campo,
                    value: campo.IdCampo,
                    text: campo.Descripcion,
                });
                return acc;
            }, {});
        },


        // Mutación para establecer los valores de ValorCampo
        SET_VALORES_CAMPO: (state, valores) => {
            if (!valores || typeof valores !== 'object') {
                console.error('❌ valoresCampoList no es un objeto válido:', valores);
                return;
            }

            let valoresArray = Object.values(valores).flat(); // Convierte el objeto en un array de valores

            state.valoresCampoList = valoresArray.reduce((acc, valor) => {
                if (!acc[valor.IdCampo]) {
                    acc[valor.IdCampo] = [];
                }
                acc[valor.IdCampo].push({
                    ...valor,
                    value: valor.IdValorCampo,
                    text: valor.Descripcion,
                });
                return acc;
            }, {});
        },


        // Mutación para indicar que los datos se cargaron
        SET_LOADED_DATA: (state, loaded) => {
            state.loadedData = loaded;
        },
    },

    actions: {
        getEscalas({ commit, state }) {
            if (state.loadedData) return Promise.resolve();

            return axios.get('/repo/main/escalas')
                .then(({ data }) => {
                    console.log('Respuesta de la API:', data); // Depuración
                    if (data && Array.isArray(data.escalasList)) {
                        commit('SET_ESCALAS', data.escalasList);
                        commit('SET_SUBESCALAS', data.subescalasList);
                        commit('SET_CAMPOS', data.camposList);
                        commit('SET_VALORES_CAMPO', data.valoresCampoList);
                        commit('SET_LOADED_DATA', true);
                    } else {
                        console.error('La respuesta de la API no tiene la estructura esperada:', data);
                    }
                })
                .catch(error => {
                    console.error('Error cargando escalas:', error);
                });
        },
    },
};
