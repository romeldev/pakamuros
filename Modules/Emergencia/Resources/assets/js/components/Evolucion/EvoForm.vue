<template>
    <v-card outlined>
        <EvolucionSV :form="form" />

        <v-card-subtitle class="py-2">
            <v-icon left>mdi-information</v-icon>
            <span>ATENCION</span>
        </v-card-subtitle>
        <v-row class="m-2">
            <!-- Fecha -->
            <v-col cols="12" sm="6">
                <v-text-field dense outlined
                    type="datetime-local"
                    label="Fecha"
                    v-model="form.Fecha"
                    hide-details="auto"
                    :error="form.errors.has('Fecha')"
                    :error-messages="form.errors.get('Fecha')"
                    :disabled="action != 'create'"
                ></v-text-field>
            </v-col>
            <!-- IdMedico -->
            <v-col cols="12" sm="6">
                <v-text-field dense outlined
                    :items="medicosDelServicio"
                    :label="`Medico ${this.form.IdMedico || ''}`"
                    :value="form.Medico"
                    hide-details="auto"
                    :error="form.errors.has('IdMedico')"
                    :error-messages="form.errors.get('IdMedico')"
                    readonly
                    :disabled="action != 'create'"
                >
                    <template slot="append" v-if="action=='create'">
                        <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
                    </template>
                </v-text-field>
            </v-col>
        </v-row>

        <!-- Subjetivo -->
        <v-row class="m-2" v-if="esPrimeraEvolucion==false">
            <v-col cols="12">
                <v-textarea dense rows="2" label="Subjetivo" v-model="form.Subjetivo" hide-details="auto"
                    :error="form.errors.has('Subjetivo')"
                    :error-messages="form.errors.get('Subjetivo')"></v-textarea>
            </v-col>
        </v-row>

        <!-- ANAMNESIS -->
        <div v-if="esPrimeraEvolucion">
            <v-divider class="my-0"></v-divider>
            <v-card-subtitle>
                <v-icon left>mdi-clipboard-edit-outline</v-icon>
                <span>ANAMNESIS</span>
            </v-card-subtitle>
            <v-row class="mx-2 pb-5">
                <!-- Motivo -->
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2" label="Motivo de consulta" v-model="form.Motivo" hide-details="auto"
                        :error="form.errors.has('Motivo')"
                        :error-messages="form.errors.get('Motivo')"></v-textarea>
                </v-col>
                <!-- TiempoEnfermedad -->
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2" label="Tiempo de efermedad" v-model="form.TiempoEnfermedad" hide-details="auto"
                        :error="form.errors.has('TiempoEnfermedad')"
                        :error-messages="form.errors.get('TiempoEnfermedad')"></v-textarea>
                </v-col>
                <!-- Relato -->
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2" label="Relato" v-model="form.Relato" hide-details="auto"
                        :error="form.errors.has('Relato')"
                        :error-messages="form.errors.get('Relato')"></v-textarea>
                </v-col>
                <!-- Antecedentes -->
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2" label="Antecedentes" v-model="form.Antecedentes" hide-details="auto"
                        :error="form.errors.has('Antecedentes')"
                        :error-messages="form.errors.get('Antecedentes')"></v-textarea>
                </v-col>
            </v-row>
        </div>

        <!-- EXAMEN FISICO -->
        <v-divider class="my-0"></v-divider>
        <v-card-subtitle>
            <v-icon left>mdi-human</v-icon>
            <span>EXAMEN FISICO</span>
        </v-card-subtitle>
        <v-row class="mx-2">
            <v-col cols="12">
                <ExamenFisico :form="form" />
                <ErrorMessage class="pt-3" v-if="form.errors.has('ExamenFisico')"
                    :message="form.errors.get('ExamenFisico')" />
            </v-col>
        </v-row>


        <div v-if="esPrimeraEvolucion==false">
            <v-divider class="mb-0"></v-divider>
            <v-row class="mx-2 mt-3">
                <!-- Apreciacion -->
                <v-col cols="12">
                    <v-textarea dense rows="2" label="Apreciacion" v-model="form.Apreciacion"
                        hide-details="auto" :error="form.errors.has('Apreciacion')"
                        :error-messages="form.errors.get('Apreciacion')"></v-textarea>
                </v-col>
                <error-message :message="form.errors.get('IdAtencion')" />
                <error-message :message="form.errors.get('IdServicio')" />
            </v-row>
        </div>

        <v-card-actions class="mx-3">
            <v-btn color="grey dark-1" dark @click="$emit('click:clear')"
                v-if="['create', 'edit', 'show'].includes(action)">Limpiar
            </v-btn>

            <v-btn
                color="info"
                v-if="form.IdEvolucion"
                @click="printEvolucion()"
                title="Imprimir evolucion"
            >
                <v-icon>mdi-printer</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
            <v-btn color="error" @click="$emit('click:delete')" v-if="action == 'edit'"
                :loading="deleting">Eliminar</v-btn>
            <v-btn color="success" @click="$emit('click:submit')" v-if="action == 'edit'"
                :loading="saving">Actualizar</v-btn>
            <v-btn color="primary" @click="$emit('click:submit')" v-if="action == 'create'"
                :loading="saving">Crear</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import ExamenFisico from './ExamenFisico.vue'
import EvolucionSV from './EvolucionSV.vue'
import { mapState } from 'vuex'

export default {
    props: {
        form: { type: Object },
        action: { type: String },
        esPrimeraEvolucion: { type: Boolean },
        saving: { type: Boolean },
        deleting: { type: Boolean },
    },

    components: {
        ExamenFisico,
        EvolucionSV,
    },

    data() {
        return {
        }
    },

    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            evolucion: state => state.emergencia.evolucion.form,
        }),

        medicosDelServicio() {
            return this.medicos.filter(m => m.Servicios.includes(this.form.IdServicio))
        },
    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        },

        printEvolucion() {
            window.open(`/emergencia/evoluciones/${this.form.IdEvolucion}/historia`, '_blank')
        },
    }
}
</script>

<style>

</style>
