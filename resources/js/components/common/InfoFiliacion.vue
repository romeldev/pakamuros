<template>
    <v-card  :color="esDeNuestroEstab?'blue lighten-5': 'red lighten-5'" outlined :loading="loading">
        <v-card-subtitle class="py-2 font-weight-bold">FILIACION - SIS</v-card-subtitle>
        <v-card-text v-if="form.IdSiaSis">
            ID: {{ form.IdSiaSis }}<br>
            Codigo: {{ form.CodigoAsegurado }}<br>
            Estab: {{ `${form.CodigoEstab} - ${form.DescripcionEstab}` }}<br>
            Ubicacion: {{ form.UbicacionEstab }}<br>
        </v-card-text>
    </v-card>
</template>

<script>

import { mapState } from 'vuex';
export default {
    props: {
        info: {
            type: Object,
            default: () => ({})
        },
    },

    data() {
        return {
            form: new Form({
                IdSiaSis: null,
                CodigoAsegurado: null,
                CodigoEstab: null,
                UbicacionEstab: null,
                DescripcionEstab: null,
            }),
            
            loading: false,
        }
    },

    computed: {
        ...mapState({
            config: state => state.system.config,
        }),

        esDeNuestroEstab() {
            return this.form.CodigoEstab == this.config.CodigoEstablecimiento
        }
    },

    methods: {
        fillData(data) {
            this.form.fill(data)
        },

        clearData() {
            this.form.reset()
        },

        async fetchData(numero) {
            try {
                this.loading = true
                const params = {
                    TipoBusqueda: 'PorDocumento', // PorFiliacion
                    TipoDocumento: 1, //DNI
                    NroDocumento: numero,
                }
                const {data} = await axios.get(`/buscar/filiacion-sis`, {params})

                if(data.status) {
                    const filiacion = data.filiacion
                    this.form.IdSiaSis = filiacion.idSiasis
                    this.form.CodigoAsegurado = filiacion.CodigoAsegurado
                    this.form.CodigoEstab = filiacion.CodigoEstablAdscripcion
                    this.form.UbicacionEstab = filiacion.DescEESSUbigeo
                    this.form.DescripcionEstab = filiacion.Establecimiento

                    console.log(filiacion)

                }else{
                    this.$toast('warning', data.error)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener datos de filiacion')                
            } finally {
                this.loading = false
            }
        }
    },
}
</script>

<style>

</style>