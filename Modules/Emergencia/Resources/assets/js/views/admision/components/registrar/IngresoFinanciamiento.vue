<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- financiamiento.IdFuenteFinanciamiento -->
                <v-col cols="12">
                    <v-select dense
                        :items="fuentesFinanciamiento"
                        item-value="IdFuenteFinanciamiento"
                        item-text="Descripcion"
                        label="Fte. Financiam/IAFA"
                        v-model="form.financiamiento.IdFuenteFinanciamiento"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.IdFuenteFinanciamiento')"
                        :error-messages="form.errors.get('financiamiento.IdFuenteFinanciamiento')"
                        @change="changeFuenteFinanciamiento()"
                    ></v-select>
                </v-col>
                <!-- financiamiento.IdFormaPago -->
                <v-col cols="12">
                    <v-select dense
                        :items="financiamientoTipos"
                        item-value="idTipoFinanciamiento"
                        item-text="Descripcion"
                        label="Producto/Plan"
                        v-model="form.financiamiento.IdFormaPago"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.IdFormaPago')"
                        :error-messages="form.errors.get('financiamiento.IdFormaPago')"
                    ></v-select>
                </v-col>

                <!-- financiamiento.CodigoPrestacion -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="sisServicios"
                        item-value="dServicioCodigo"
                        item-text="text"
                        label="Cod.Prestacion (SIS)"
                        v-model="form.financiamiento.CodigoPrestacion"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.CodigoPrestacion')"
                        :error-messages="form.errors.get('financiamiento.CodigoPrestacion')"
                    ></v-autocomplete>
                </v-col>
                <!-- financiamiento.numero_afiliacion_sis -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        type="number"
                        label="N° Afiliación (SIS)"
                        v-model="form.financiamiento.numero_afiliacion_sis"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.numero_afiliacion_sis')"
                        :error-messages="form.errors.get('financiamiento.numero_afiliacion_sis')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        fuentesFinanciamiento: { type: Array, default: () => [] },
    },

    data() {
        return {
            financiamientoTipos: [],
            sisServicios: [],

            justOpenEdit: false,
        }
    },

    computed: {
        modoEdicion() {
            return this.form.registro.IdAtencion? true: false
        }
    },

    watch: {
        'form.registro.IdAtencion': {
            immediate: true,
            handler(value) {
                if(value) {
                    this.justOpenEdit = true
                }else {
                    this.justOpenEdit = false
                }
            }
        }
    },

    methods: {
        changeFuenteFinanciamiento() {
            this.form.financiamiento.IdFormaPago = null
            this.form.financiamiento.CodigoPrestacion = null
            this.getTiposFinanciamientos()
        },

        async getTiposFinanciamientos(){
            this.financiamientoTipos = []
            try {
                const params = {
                    service: 'getTiposFinanciamientosTarifaSeleccionarPorPlan',
                    IdFuenteFinanciamiento: this.form.financiamiento.IdFuenteFinanciamiento
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.financiamientoTipos = data.financiamiento_tipos

                if(this.form.financiamiento.IdFuenteFinanciamiento==3) {
                    await this.getSisServicios()
                }
            } catch (error) {
                console.error(error.message)
            }
        },

        async getSisServicios() {
            this.sisServicios = [];
            try {
                const params = {
                    service: 'getSisServicios',
                    edadYYYYMMDD: this.calEdadYYYYMMDD(),
                    IdTipoSexo: this.form.paciente.datos.IdTipoSexo,
                    IdFuenteFinanciamiento: this.form.financiamiento.IdFuenteFinanciamiento
                }
                const {data} = await axios.get('/common', {params})
                this.sisServicios = data.servicios.map( item => {
                    return {
                        ...item,
                        text: item.dServicioCodigo+'- '+item.dServicio
                    }
                })
                console.log(data)
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo recuperar los servicios SIS')
            }
        },

        calEdadYYYYMMDD(){
            const horaNac = this.form.paciente.datos.HoraNacimiento
            const fechaNac = this.form.paciente.datos.FechaNacimiento
            const fechaHoraNac = horaNac? fechaNac+' '+horaNac: fechaNac
            let age = this.calEdad(fechaHoraNac)
            // console.log({age})
            let YYYYMMDD = age? [ ('0000'+age.years).slice(-4), ('00'+age.months).slice(-2), ('00'+age.days).slice(-2)].join(""): "00000000"
            // console.log('YYYYMMDD', YYYYMMDD)
            return YYYYMMDD
        },

        calEdad(date, inputFormat=null) {
            if(!date) return null

            // date = this.$moment(date, inputFormat)
            date = this.$moment(date)
            let now = this.$moment()

            let years = now.diff(date, 'year');
            date.add(years, 'years');

            let months = now.diff(date, 'months');
            date.add(months, 'months');

            let days = now.diff(date, 'days');
            date.add(days, 'days');

            let hours = now.diff(date, 'hours');
            date.add(hours, 'hours');

            let minutes = now.diff(date, 'minutes');
            date.add(minutes, 'minutes');

            let seconds = now.diff(date, 'seconds');

            return {years, months, days, hours, minutes, seconds}
            // date = this.$moment(date, inputFormat)
            // const years = this.$moment().diff(date, 'years',false);
            // const months = this.$moment().diff(date, 'months',false);
            // const days = this.$moment().diff(date, 'days',false);
            // const hours = this.$moment().diff(date, 'hours',false);
        },


    }
}
</script>

<style>

</style>
