<template>
    <v-card outlined>
        <v-row dense no-gutters class="m-2">
            <v-col cols="12" sm="12" md="6">
                <v-row dense justify="space-between">
                    <v-col cols="12">
                        <v-row dense no-gutters>
                            <v-col cols="auto">
                                <v-autocomplete v-model="condicion" :items="condiciones" :readonly="readonly"
                                    label="Condición dental" hide-details dense clearable outlined full-width>
                                </v-autocomplete>
                            </v-col>
                            <v-col cols="auto" v-if="tieneEstado">
                                <v-checkbox dense outlined class="custom-checkbox" checked
                                    :label="estado ? 'BUEN ESTADO' : 'MAL ESTADO'" v-model="estado" hide-details="auto">
                                </v-checkbox>
                            </v-col>
                            <v-spacer />
                            <v-col cols="auto">
                                <v-btn color="error" rounded small @click="openGlosario()" outlined>
                                    <v-icon>mdi-file-document</v-icon>GLOSARIO</v-btn>
                            </v-col>
                            <v-col cols="auto">
                                <v-btn rounded small @click="openHistorial()"> <v-icon>mdi-history</v-icon>
                                    HISTORIAL</v-btn>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" class="mt-3">
                        <Odontograma :readonly="readonly" :openModal="isNull(condicion)" :dientesIni="DientesIni"
                            @updated="updateDientesIniciales" @dienteSelected="dienteSelected" />
                    </v-col>
                </v-row>
            </v-col>
            <v-col cols="12" sm="12" md="6">
                <v-row dense>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Cariados" v-model="form.Cariados" hide-details="auto" clearable
                            :error-messages="form.errors.get('Cariados')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Perdidos" v-model="form.Perdidos" hide-details="auto" clearable
                            :error-messages="form.errors.get('Perdidos')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Por extraer" v-model="form.Extraer" hide-details="auto" clearable
                            :error-messages="form.errors.get('Extraer')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Obturados" v-model="form.Obturados" hide-details="auto" clearable
                            :error-messages="form.errors.get('Obturados')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <!-- <v-col cols="2">
                        <v-text-field dense outlined label="CPOD/CEOD" v-model="form.CPOD_CEOD" hide-details="auto"
                            :error-messages="form.errors.get('CPOD_CEOD')" :readonly="readonly">
                        </v-text-field>
                    </v-col> -->
                    <v-col cols="4">
                        <v-select label="Tipo Oclusión" hide-details="auto" dense outlined :readonly="readonly" clearable
                            v-model="form.OclusionId" :items="meta['oclusiones'] || []" :loading="form.busy"
                            :error-messages="form.errors.get('OclusionId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Experiencia de caries" hide-details="auto" dense outlined :readonly="readonly" clearable
                            v-model="form.ExpCariesId" :items="meta['experienciasCaries'] || []" :loading="form.busy"
                            :error-messages="form.errors.get('ExpCariesId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Consumo de azúcares" hide-details="auto" dense outlined clearable
                            v-model="form.ConsAzucarId" :readonly="readonly" :items="meta['consumosAzucar'] || []"
                            :loading="form.busy" :error-messages="form.errors.get('ConsAzucarId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Estado de Higiene(IHO-s)" hide-details="auto" dense outlined clearable
                            :readonly="readonly" v-model="form.EstadoHigieneId" :items="meta['estadosHigiene'] || []"
                            :loading="form.busy" :error-messages="form.errors.get('EstadoHigieneId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Riesgo de Caries" hide-details="auto" dense outlined clearable
                            v-model="form.NivelRiesgoId" :readonly="readonly" :items="meta['riesgosCaries'] || []"
                            :loading="form.busy" :error-messages="form.errors.get('NivelRiesgoId')">
                        </v-select>
                    </v-col>
                    <v-col cols="12">
                        <v-textarea dense outlined label="Observaciones" v-model="form.Observaciones" clearable
                            hide-details="auto" :error-messages="form.errors.get('Observaciones')" :readonly="readonly"
                            rows="2">
                        </v-textarea>
                    </v-col>
                    <!-- SolicitudesProcedimientos -->
                    <!-- <v-col cols="12">
                        <SolicitudesProcedimientos ref="SolicitudesProcedimientos" :readonly="readonly"
                            :IdCuenta="atencion.IdCuenta" :diagnosticos="diagnosticos"
                            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                            :IdPuntoCarga="atencion.IdPuntoCargaSI" :items="solicitudesProcedimientos" />
                    </v-col> -->
                    <v-col cols="12" align="center">
                        <strong>RESUMEN DE CONDICIÓN DENTAL</strong>
                        <div class="resumen-scroll">
                            <ResumenCondiciones :dientes="DientesIni" />
                        </div>
                    </v-col>
                </v-row>
            </v-col>
        </v-row>
        <v-card-actions>
            <v-btn color="error" @click="openPrint()" :disabled="isNull(form.id)">
                <v-icon left large>mdi-file-pdf-box</v-icon>
                FORMATO
            </v-btn>
            <v-spacer></v-spacer>
            <v-btn color="primary" @click="onSave()" :disabled="!dataChanged || readonly">GUARDAR</v-btn>
        </v-card-actions>
        <Historial ref="historialRef" :readonly="readonlyHistorial" @handleItem="handleEvaluacion" />
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import Odontograma from '@moduleOdonto/components/odontograma/Odontograma.vue'
import ResumenCondiciones from '@moduleOdonto/components/odontograma/ResumenCondiciones.vue'
import Historial from '@moduleOdonto/components/odontograma/Historial.vue'
import RiesgoCaries from '@moduleOdonto/components/RiesgoCaries.vue'
import { exportDientes, processDientesRaw, insertConditionDiente } from '@moduleOdonto/plugins/helpers'
import DienteClass from '@moduleOdonto/plugins/DienteClass'
// import SolicitudesProcedimientos from '@moduleCommon/components/SolicitudProcedimientoCab/Index.vue'
import SolicitudesProcedimientos from '@moduleCommon/components/SolicitudProcedimiento/Index.vue'

export default {
    props: {
        readonly: { type: Boolean },
        atencion: { type: Object },
        evaluacion: { type: Object },
    },
    components: {
        Odontograma,
        RiesgoCaries,
        SolicitudesProcedimientos,
        ResumenCondiciones,
        Historial
    },

    data() {
        return {
            meta: {},
            DientesIni: [],
            condicion: null,
            estado: true,
            form: new Form({
                id: null,
                CuentaId: null,
                Cariados: 0,
                Obturados: 0,
                Perdidos: 0,
                Extraer: 0,
                CPOD_CEOD: 0,
                OclusionId: null,
                ExpCariesId: null,
                ConsAzucarId: null,
                EstadoHigieneId: null,
                NivelRiesgoId: null,
                IndicePB: null,
                IndicePC: null,
                ihoS: null,
                Observaciones: null,
                IndiceHigieneOralSimple: [],
                DientesIni: [],
            }),

            formData: null,
        }
    },

    computed: {
        ...mapState({
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
        }),
        dataChanged() {
            return JSON.stringify(this.form.data()) !== JSON.stringify(this.formData)
        },
        condiciones() {
            if (!this.meta['condiciones']) return [];
            return this.meta['condiciones'].filter((c) => c.no_seccion || c.header);
        },
        tieneEstado() {
            if (this.isNull(this.condiciones)) return false;
            let condicion = this.condiciones.find(
                (item) => item.value === this.condicion
            );
            if (this.isNull(condicion)) return false;
            return condicion.tiene_estado;
        },
        readonlyHistorial() {
            return this.readonly || this.isNotNull(this.form.id);
        }
    },

    watch: {
        evaluacion: {
            immediate: true,
            deep: true,
            handler(value) {
                if (value) {
                    this.loadEvaluacion(value);
                }
            }
        },
        DientesIni: {
            immediate: true,
            deep: true,
            handler() {
                this.form.DientesIni = this.DientesIni;
            }
        },
    },
    async created() {
        await this.getMeta();
    },
    methods: {
        async onSave() {
            try {
                this.form.busy = true
                exportDientes(this.form.DientesIni);
                const { data } = await this.form.put(`/externa/atenciones/${this.atencion.IdAtencion}/odonto/evaluacion`)
                this.$store.commit('externa/atencion/SET_ODONTO_EVALUACION', data.data)
                this.$toast('success', 'Datos de consulta guardados!')
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false
            }
        },

        async getMeta() {
            try {
                this.form.busy = true;
                let params = { service: 'crudEvaluacion' };
                let { data } = await axios.get('/odonto', { params: params });
                this.meta = data;
                // if (this.form.IndiceHigieneOralSimple.length === 0) {
                //     this.form.IndiceHigieneOralSimple = data['indiceHigieneOralIni'];
                // }
                this.formData = this.form.data();
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },

        updateDientesIniciales(diente) {
            let index = this.DientesIni.findIndex(
                (x) => x.id === diente.id
            );
            let dientesIniciales = new Array(...this.DientesIni);
            if (index !== -1) {
                dientesIniciales[index] = new DienteClass(diente);
            } else {
                dientesIniciales.push(new DienteClass(diente));
            }
            this.DientesIni = dientesIniciales;
        },

        async dienteSelected(data) {
            if (!this.condicion) return;
            let diente = data.diente;
            let metaCondicion = this.condiciones.find(
                (item) => item.value === this.condicion
            );
            metaCondicion.estado = this.estado;
            let alter = insertConditionDiente(
                data.condiciones,
                metaCondicion,
                null,
            );
            diente.condiciones = new Map(alter);
            this.updateDientesIniciales(diente);
            //this.condiciones = new Map(alter);
        },

        openPrint() {
            window.open(`/odonto/evaluacion/${this.form.id}/formato`, '_blank');
        },

        openHistorial() {
            this.$refs.historialRef.open(this.atencion.IdPaciente);
        },
        openGlosario() {
            window.open('/storage/docs/NORMA_TECNICA_PARA_SALUD_ODONTOGRAMA.pdf', '_blank');
        },
        handleEvaluacion(value) {
            //remove id
            delete value.id;
            this.loadEvaluacion(value);
        },
        loadEvaluacion(value) {
            let dientesIni = value.DientesIni || [];
            dientesIni = processDientesRaw(dientesIni);
            this.formData = {
                id: value.id || null,
                CuentaId: this.atencion.IdCuenta,
                Cariados: value.Cariados || 0,
                Obturados: value.Obturados || 0,
                Perdidos: value.Perdidos || 0,
                Extraer: value.Extraer || 0,
                CPOD_CEOD: value.CPOD_CEOD || 0,
                OclusionId: value.OclusionId || null,
                ExpCariesId: value.ExpCariesId || null,
                ConsAzucarId: value.ConsAzucarId || null,
                EstadoHigieneId: value.EstadoHigieneId || null,
                NivelRiesgoId: value.NivelRiesgoId || null,
                IndicePB: value.IndicePB,
                IndicePC: value.IndicePC,
                ihoS: value.ihoS,
                IndiceHigieneOralSimple: value.IndiceHigieneOralSimple || [],
                DientesIni: dientesIni,
                Observaciones: value.Observaciones || null,
            }
            this.DientesIni = dientesIni;
            this.form.fill(JSON.parse(JSON.stringify(this.formData)))
        }
    }
}
</script>

<style scoped>
.custom-checkbox>>>.v-label {
    /* padding-bottom: 0 !important; */

    margin-bottom: 0px !important;
}

.resumen-scroll {
    height: calc(50vh - 64px - 96px - 32px);
    overflow-y: auto;
}
</style>
