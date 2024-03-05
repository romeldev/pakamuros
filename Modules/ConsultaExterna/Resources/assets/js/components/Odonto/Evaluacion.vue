<template>
    <v-card outlined>
        <v-row dense no-gutters class="m-2">
            <v-col cols="6">
                <Odontograma :readonly="readonly" :dientesIni="DientesIni" @updated="updateDientesIniciales" />
            </v-col>
            <v-col cols="6">
                <v-row dense>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Cariados" v-model="form.Cariados" hide-details="auto"
                            :error-messages="form.errors.get('Cariados')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Perdidos" v-model="form.Perdidos" hide-details="auto"
                            :error-messages="form.errors.get('Perdidos')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Por extraer" v-model="form.Extraer" hide-details="auto"
                            :error-messages="form.errors.get('Extraer')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2">
                        <v-text-field dense outlined label="Obturados" v-model="form.Obturados" hide-details="auto"
                            :error-messages="form.errors.get('Obturados')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <!-- <v-col cols="2">
                        <v-text-field dense outlined label="CPOD/CEOD" v-model="form.CPOD_CEOD" hide-details="auto"
                            :error-messages="form.errors.get('CPOD_CEOD')" :readonly="readonly">
                        </v-text-field>
                    </v-col> -->
                    <v-col cols="4">
                        <v-select label="Tipo Oclusión" hide-details="auto" dense outlined :readonly="readonly"
                            v-model="form.OclusionId" :items="meta['oclusiones'] || []" :loading="form.busy"
                            :error-messages="form.errors.get('OclusionId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Experiencia de caries" hide-details="auto" dense outlined :readonly="readonly"
                            v-model="form.ExpCariesId" :items="meta['experienciasCaries'] || []" :loading="form.busy"
                            :error-messages="form.errors.get('ExpCariesId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Consumo de azúcares" hide-details="auto" dense outlined v-model="form.ConsAzucarId"
                            :readonly="readonly" :items="meta['consumosAzucar'] || []" :loading="form.busy"
                            :error-messages="form.errors.get('ConsAzucarId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Estado de Higiene(IHO-s)" hide-details="auto" dense outlined :readonly="readonly"
                            v-model="form.EstadoHigieneId" :items="meta['estadosHigiene'] || []" :loading="form.busy"
                            :error-messages="form.errors.get('EstadoHigieneId')">
                        </v-select>
                    </v-col>
                    <v-col cols="6">
                        <v-select label="Riesgo de Caries" hide-details="auto" dense outlined v-model="form.NivelRiesgoId"
                            :readonly="readonly" :items="meta['riesgosCaries'] || []" :loading="form.busy"
                            :error-messages="form.errors.get('NivelRiesgoId')">
                        </v-select>
                    </v-col>
                </v-row>
                <v-row dense align="center">
                    <v-col cols="3" align="center">
                        <div style="width: 10rem">
                            <RiesgoCaries />
                        </div>
                    </v-col>
                    <v-col cols="9">
                        <table width="100%">
                            <tbody>
                                <tr>
                                    <td rowspan="2" class="border-box text-center">PLACA BLANCA *</td>
                                    <td colspan="2" class="border-box text-center">PIEZAS</td>
                                    <td rowspan="2" class="border-box text-center">PLACA CALCIFICADA **</td>
                                </tr>
                                <tr>
                                    <td>D</td>
                                    <td>P</td>
                                </tr>
                                <tr>
                                    <template v-for="(group, keyG) in form.IndiceHigieneOralSimple.divide()">
                                        <td :key="keyG" colspan="2">
                                            <table>
                                                <template v-for="(item, key) in group">
                                                    <tr :key="key">
                                                        <template v-if="item.tipo_pieza == 'D'">
                                                            <td>
                                                                <v-text-field dense flat v-model="item.resultado"
                                                                    hide-details="auto" :readonly="readonly"
                                                                    :error-messages="form.errors.get(`IndiceHigieneOralSimple.${key}.resultado`)"
                                                                    type="text" pattern="[0-3]*" />
                                                            </td>
                                                            <td class="no-index">{{ item.pieza }}</td>
                                                        </template>
                                                        <template v-if="item.tipo_pieza == 'P'">
                                                            <td class="no-index">{{ item.pieza }}</td>
                                                            <td>
                                                                <v-text-field dense flat v-model="item.resultado"
                                                                    hide-details="auto" :readonly="readonly"
                                                                    :error-messages="form.errors.get(`IndiceHigieneOralSimple.${key + 6}.resultado`)"
                                                                    type="text" pattern="[0-3]*" />
                                                            </td>
                                                        </template>
                                                    </tr>
                                                </template>
                                            </table>
                                        </td>
                                    </template>
                                </tr>
                            </tbody>
                        </table>
                    </v-col>
                </v-row>
                <v-row dense>
                    <v-col cols="4">
                        <v-text-field dense outlined label="Índice PB" v-model="form.IndicePB" hide-details="auto"
                            :error-messages="form.errors.get('IndicePB')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="4">
                        <v-text-field dense outlined label="Índice PC" v-model="form.IndicePC" hide-details="auto"
                            :error-messages="form.errors.get('IndicePC')" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="4">
                        <v-text-field dense outlined label="IHO-s" v-model="form.ihoS" hide-details="auto"
                            :error-messages="form.errors.get('ihoS')" :readonly="readonly">
                        </v-text-field>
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
            <v-btn color="primary" @click="onSave()" :disabled="!dataChanged">GUARDAR</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Odontograma from '@moduleOdonto/components/odontograma/Odontograma.vue'
import RiesgoCaries from '@moduleOdonto/components/RiesgoCaries.vue'
import { exportDientes, processDientesRaw } from '@moduleOdonto/plugins/helpers'

export default {
    props: {
        readonly: { type: Boolean },
        atencion: { type: Object },
        evaluacion: { type: Object },
    },
    components: {
        Odontograma,
        RiesgoCaries
    },

    data() {
        return {
            meta: {},
            DientesIni: [],
            form: new Form({
                id: null,
                CuentaId: null,
                Cariados: 0,
                Obturados: 0,
                Perdidos: 0,
                Extraer: 0,
                CPOD_CEOD: 0,
                ExpCariesId: null,
                ConsAzucarId: null,
                EstadoHigieneId: null,
                NivelRiesgoId: null,
                IndicePB: null,
                IndicePC: null,
                ihoS: null,
                IndiceHigieneOralSimple: [],
                DientesIni: [],
            }),

            formData: null,
        }
    },

    computed: {
        dataChanged() {
            return JSON.stringify(this.form.data()) !== JSON.stringify(this.formData)
        }
    },

    watch: {
        evaluacion: {
            immediate: true,
            deep: true,
            handler(value) {
                if (value) {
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
                        ExpCariesId: value.ExpCariesId || null,
                        ConsAzucarId: value.ConsAzucarId || null,
                        EstadoHigieneId: value.EstadoHigieneId || null,
                        NivelRiesgoId: value.NivelRiesgoId || null,
                        IndicePB: value.IndicePB,
                        IndicePC: value.IndicePC,
                        ihoS: value.ihoS,
                        IndiceHigieneOralSimple: value.IndiceHigieneOralSimple || [],
                        DientesIni: dientesIni,
                    }
                    this.DientesIni = dientesIni;
                    this.form.fill(JSON.parse(JSON.stringify(this.formData)))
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

        openPrint(){
            window.open(`/odonto/evaluacion/${this.form.id}/print`, '_blank');
        }
    }
}
</script>
