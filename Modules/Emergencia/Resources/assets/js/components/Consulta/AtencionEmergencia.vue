<template>
    <v-card outlined :loading="loading" tile flat>
        <v-card-title class="d-flex py-2">
            <v-icon left v-if="icon">{{icon}}</v-icon>
            {{ title }}
            <!-- change: {{ dataChanged }} -->
            <v-spacer></v-spacer>

            <v-btn small outlined color="info" v-if="form.TieneFechaRegistro"
                to="evolucion"
                class="ml-2"
                :disabled="loading"
            >
                Evolucion
            </v-btn>

            <v-btn small outlined color="primary" v-if="form.TieneFechaRegistro==false"
                @click="onSubmit('create')"
                :loading="saving"
                class="ml-2"
                :disabled="loading"
            >
                Guardar
            </v-btn>
            <v-btn small outlined color="success" v-else
                @click="onSubmit('update')"
                :loading="saving"
                class="ml-2"
                :disabled="loading"
            >
                Actualizar
            </v-btn>
        </v-card-title>
        <v-card-text class="pa-0 pb-3">
            <v-row class="ma-3">
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="medicosDelServicio"
                        label="Medico"
                        v-model="form.IdMedico"
                        hide-details="auto"
                        :error="form.errors.has('IdMedico')"
                        :error-messages="form.errors.get('IdMedico')"
                        :disabled="form.TieneFechaRegistro"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        type="datetime-local"
                        label="Fecha de Registro"
                        v-model="form.FechaRegistro"
                        hide-details="auto"
                        :error="form.errors.has('FechaRegistro')"
                        :error-messages="form.errors.get('FechaRegistro')"
                        :disabled="form.TieneFechaRegistro"
                    ></v-text-field>
                </v-col>
            </v-row>
            <v-divider class="ma-0"></v-divider>


            <!-- Anamnesis -->
            <v-card-subtitle>
                <v-icon left>mdi-help-circle</v-icon>
                <span>ANAMNESIS</span>
            </v-card-subtitle>
            <v-row class="mx-2">
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Motivo de Consulta"
                        v-model="form.Motivo"
                        hide-details="auto"
                        :error="form.errors.has('Motivo')"
                        :error-messages="form.errors.get('Motivo')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Tiempo de Enfermedad"
                        v-model="form.TE"
                        hide-details="auto"
                        :error="form.errors.has('TE')"
                        :error-messages="form.errors.get('TE')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Relato"
                        v-model="form.Relato"
                        hide-details="auto"
                        :error="form.errors.has('Relato')"
                        :error-messages="form.errors.get('Relato')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Antecedentes"
                        v-model="form.Antecedentes"
                        hide-details="auto"
                        :error="form.errors.has('Antecedentes')"
                        :error-messages="form.errors.get('Antecedentes')"
                    ></v-textarea>
                </v-col>
                <!-- <v-col cols="12" sm="6">
                    <v-textarea dense rows="1"
                        label="RAMS"
                        v-model="form.Rams"
                        hide-details="auto"
                        :error="form.errors.has('Rams')"
                        :error-messages="form.errors.get('Rams')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="1"
                        label="Transfunciones"
                        v-model="form.Transfunciones"
                        hide-details="auto"
                        :error="form.errors.has('Transfunciones')"
                        :error-messages="form.errors.get('Transfunciones')"
                    ></v-textarea>
                </v-col> -->
            </v-row>

            <v-divider class="mb-0"></v-divider>
            <!-- Examen Fisico -->
            <v-card-subtitle>
                <v-icon left>mdi-human</v-icon>
                <span>EXAMEN FISICO</span>
            </v-card-subtitle>
            <v-row class="mx-2">
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="General"
                        v-model="form.EFGeneral"
                        hide-details="auto"
                        :error="form.errors.has('EFGeneral')"
                        :error-messages="form.errors.get('EFGeneral')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="Respiratorio"
                        v-model="form.EFRespiratorio"
                        hide-details="auto"
                        :error="form.errors.has('EFRespiratorio')"
                        :error-messages="form.errors.get('EFRespiratorio')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="Cardiovascular"
                        v-model="form.EFCardiovascular"
                        hide-details="auto"
                        :error="form.errors.has('EFCardiovascular')"
                        :error-messages="form.errors.get('EFCardiovascular')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="Abdomen"
                        v-model="form.EFAbdomen"
                        hide-details="auto"
                        :error="form.errors.has('EFAbdomen')"
                        :error-messages="form.errors.get('EFAbdomen')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="Neurologico"
                        v-model="form.EFNeurologico"
                        hide-details="auto"
                        :error="form.errors.has('EFNeurologico')"
                        :error-messages="form.errors.get('EFNeurologico')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="Genitorurinario"
                        v-model="form.EFGentouriano"
                        hide-details="auto"
                        :error="form.errors.has('EFGentouriano')"
                        :error-messages="form.errors.get('EFGentouriano')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="Locomotor"
                        v-model="form.EFLocomotor"
                        hide-details="auto"
                        :error="form.errors.has('EFLocomotor')"
                        :error-messages="form.errors.get('EFLocomotor')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" md="6">
                    <v-textarea dense rows="1"
                        label="Otros"
                        v-model="form.Otros"
                        hide-details="auto"
                        :error="form.errors.has('Otros')"
                        :error-messages="form.errors.get('Otros')"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {

    props: {
        atencion: { type: Object, default: () => { } },
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'CONSULTA EMERGENCIA',
            loading: false,
            saving: false,

            form: new Form({
                IdAtencionEmergencia: null,
                Motivo: null,
                TE: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGentouriano: null,
                EFLocomotor: null,
                Otros: null,

                IdMedico: null,
                IdEvolucion: null,
                FechaRegistro: null,
                TieneFechaRegistro: false,
            }),

            formDB: new Form({
                Motivo: null,
                TE: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGentouriano: null,
                EFLocomotor: null,
                Otros: null,
            })
        }
    },

    mounted() {
        this.getData()

        // si no tiene datos de la consulta de emergencia copiar los del triaje
    },

    computed: {
        dataChanged() {
            let changed = false

            const keys = Object.keys(this.form.data())
            for (let index = 0; index < keys.length; index++) {
                const key = keys[index]
                if( this.form[key]!=this.formDB[key]){
                    changed = true
                    break
                }
            }
            return changed
        },

        ...mapState({
            IdAtencion: (state) => state.emergencia.atencion.IdAtencion,
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio ==2)
        },

        medicosEmergencia() {
            const IdServiciosEmergencia = this.serviciosEmergencia.map(x => x.IdServicio)
            return this.medicos.filter( medico => medico.Servicios.some(servicio => IdServiciosEmergencia.includes(servicio)) )
        },

        medicosDelServicio() {
            return this.medicos.filter(m => m.Servicios.includes(this.atencion.IdServicioIngreso)).sort((a, b) => a.text.localeCompare(b.text))
        }
    },

    methods: {
        async getData() {
            this.loading = true
            const data = await this.$store.dispatch('emergencia/atencion/getConsultaEmergencia')
            this.loading = false
            const atencionEmergencia = JSON.parse(JSON.stringify(data))
            this.fillData(atencionEmergencia)
        },

        async onSubmit(action) {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `/emergencia/atenciones/${this.IdAtencion}/consulta-emergencia`
                const {data} = await this.form.submit(method, url)
                this.$store.commit('emergencia/atencion/SET_CONSULTA_EMERGENCIA', data.data)
                this.fillData(data.data)
                this.$toast('success', 'Datos Guardados!')
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        fillData(data) {
            if(data.FechaRegistro==null){
                data.TieneFechaRegistro = false
                data.FechaRegistro = this.$moment().format('YYYY-MM-DDTHH:mm')

                // seleccionar medico autenticado (automatico)
                const IdMedico = this.$store.getters['GET_USER'].IdMedico
                const foundMedico = this.medicosDelServicio.find(x => x.IdMedico==IdMedico)
                if(foundMedico) this.form.IdMedico = IdMedico
            }else{
                // alert('ya tiene medico')
                data.TieneFechaRegistro = true
                data.FechaRegistro = this.$moment(data.FechaRegistro).format('YYYY-MM-DDTHH:mm')
            }
            // this.formDB.fill(atencionEmergencia)
            this.form.fill(data)
        },
    }
}
</script>

<style>

</style>
