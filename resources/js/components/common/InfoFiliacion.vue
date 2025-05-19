<template>
    <div>
        <v-card  :color="form.IdSiaSis? (esDeNuestroEstab? 'blue lighten-5': 'red lighten-5'): null" outlined :loading="loading">
            <v-card-subtitle class="py-2 font-weight-bold"><v-icon size="20" left>mdi-alpha-s-box-outline</v-icon>FILIACIÓN</v-card-subtitle>
            <v-card-text v-if="form.IdSiaSis">
                <!-- ID: {{ form.IdSiaSis }}<br> -->
                Código: {{ form.CodigoAsegurado }}<br>
                Estab: {{ `${form.CodigoEstab} - ${form.DescripcionEstab}` }}<br>
                Ubicación: {{ form.UbicacionEstab }}<br>

                <span>
                    Estado:
                    <v-chip x-small class="success" v-if="form.Estado==1">Activo</v-chip>
                    <v-chip x-small class="error" v-else>Desactivado</v-chip>
                </span> <br>

                <span v-if="form.FechaCaducidad">
                    F. Caducidad: {{ $moment(form.FechaCaducidad).format('DD/MM/YYYY') }}<br>
                </span>
            </v-card-text>
        </v-card>
    </div>

</template>

<script>

import { mapState } from 'vuex';
export default {
    props: {
        info: {
            type: Object,
            default: () => ({})
        },

        loading: {
            type: Boolean,
            default: false
        }
    },

    data() {
        return {
            form: new Form({
                IdSiaSis: null,
                CodigoAsegurado: null,
                CodigoEstab: null,
                UbicacionEstab: null,
                DescripcionEstab: null,
                Estado: null,
                FechaCaducidad: null,
            }),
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