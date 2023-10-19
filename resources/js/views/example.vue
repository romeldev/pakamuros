<template>
    <v-card outlined width="500" class="mx-auto">
        <v-card-title>
            Imprime Formato HIS
        </v-card-title>
        <v-card-text>
            <v-row>
                <!-- IdMedico -->
                <v-col cols="12">
                    <v-autocomplete outlined dense
                        :items="meta.medicos"
                        v-model="form.IdMedico"
                        label="Médico"
                        hide-details="auto"
                        :error="form.errors.has('IdMedico')"
                        :error-messages="form.errors.get('IdMedico')"
                        :loading="loadingMeta"
                    ></v-autocomplete>
                </v-col>
                <!-- IdServicio -->
                <v-col cols="12">
                    <v-autocomplete outlined dense
                        :items="meta.servicios"
                        v-model="form.IdServicio"
                        label="Servicio CE"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        :loading="loadingMeta"
                    ></v-autocomplete>
                </v-col>
                <!-- BuscarPor -->
                <v-col cols="12">
                    <v-select outlined dense
                        :items="filtros"
                        v-model="form.BuscarPor"
                        label="Filtro Por"
                        hide-details="auto"
                        :error="form.errors.has('BuscarPor')"
                        :error-messages="form.errors.get('BuscarPor')"
                        @change="onChangeBuscarPor"
                    ></v-select>
                </v-col>
                <!-- Fecha -->
                <v-col cols="12">
                    <v-text-field outlined dense
                        :type=" form.BuscarPor=='MesAtencion'? 'month': 'date'"
                        v-model="form.Fecha"
                        label="Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
                    ></v-text-field>
                </v-col>
                <!-- Turno -->
                <v-col cols="12">
                    <v-select outlined dense
                        :items="turnos"
                        v-model="form.Turno"
                        label="Turno"
                        hide-details="auto"
                        :error="form.errors.has('Turno')"
                        :error-messages="form.errors.get('Turno')"
                    ></v-select>
                </v-col>
            </v-row>
        </v-card-text>

        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn class="primary" @click="generateReport()">General</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
export default {
    data() {
        return {

            filtros: [
                { text: 'Fecha Atención', value: 'FechaAtencion' },
                { text: 'Fecha Cita', value: 'FechaCita' },
                { text: 'Mes de Atención', value: 'MesAtencion' },
            ],

            turnos: [
                { text: 'Mañana', value: 'M' },
                { text: 'Tarde', value: 'T' },
            ],

            form: new Form({
                BuscarPor: null,
                IdMedico: null,
                IdServicio: null,
                Fecha: null,
                Turno: 'M',
            }),

            meta: {
                servicios: [],
                servicios: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        ...mapState({
            printers: state => state.printer.printers,
            connections: state => state.printer.connections,
        }),
    },

    mounted() {
        this.getMeta()
    },

    methods: {
        generateReport() {


            if(this.validaGeneraHis()) {

            }

            const params = [
                `IdMedico=${this.form.IdMedico}`,
                `IdServicio=${this.form.IdServicio}`,
                `BuscarPor=${this.form.BuscarPor}`,
                `Fecha=${this.form.Fecha}`,
                `Turno=${this.form.Turno}`,
            ].join('&')
            
            window.open(`/externa/atenciones/reporte/his?${params}`, '_blank')
        },

        validaGeneraHis() {
            
        },

        onChangeBuscarPor() {
            if(this.form.BuscarPor=='MesAtencion') {
                if(this.form.Fecha==null) {
                    this.form.Fecha = this.$moment().format('YYYY-MM')
                }else {
                    this.form.Fecha = this.$moment(this.form.Fecha).format('YYYY-MM')
                }
            }else {
                if(this.form.Fecha==null) {
                    this.form.Fecha = this.$moment().format('YYYY-MM-DD')
                }else {
                    this.form.Fecha = this.$moment(this.form.Fecha).format('YYYY-MM-DD')
                }
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReporteHis',
                }
                const {data} = await this.form.get('/externa/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style>

</style>
