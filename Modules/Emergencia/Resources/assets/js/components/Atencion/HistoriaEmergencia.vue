<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined :loading="loading" class="imprimir">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{title}}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="my-0"></v-divider>

            <v-card-text class="pt-3">
                <v-row>
                    <!-- ANAMNESIS/ENFERMEDAD ACTUAL -->
                    <v-col cols="12">
                        <b></b>
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="2">ANAMNESIS/ENFERMEDAD ACTUAL</th>
                            </tr>
                            <tr>
                                <th width="160">Motivo de consulta:</th>
                                <td>{{ form.Anamnesis.Motivo }}</td>
                            </tr>
                            <tr>
                                <th>Tiempo de enfermedad:</th>
                                <td>{{ form.Anamnesis.TiempoEnfermedad }}</td>
                            </tr>
                            <tr>
                                <th>Relato:</th>
                                <td>{{ form.Anamnesis.Relato }}</td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- ANTECEDENTES IMPORTANTES -->
                    <v-col cols="12" sm="6">
                        <table width="100%" border="1">
                            <tr>
                                <th>ANTECEDENTES IMPORTANTES</th>
                            </tr>
                            <tr>
                                <td>{{ form.Antecedentes || '.' }}</td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- RAMS/TRANSFUSIONES -->
                    <v-col cols="12" sm="6">
                        <table width="100%" border="1">
                            <tr>
                                <th width="130">RAMS</th>
                                <td>
                                    <input
                                        v-model="form.Rams"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Rams`)
                                        }"
                                        :title="form.errors.get(`Rams`) || '' "
                                    >
                                </td>
                            </tr>
                            <tr>
                                <th>TRANSFUSIONES</th>
                                <td>
                                    <input
                                        v-model="form.Transfusiones"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Transfusiones`)
                                        }"
                                        :title="form.errors.get(`Transfusiones`) || '' "
                                    >
                                </td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- SIGNOS VITALES -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="7">SIGNOS VITALES</th>
                            </tr>
                            <tr class="text-center">
                                <th>PA</th>
                                <th>FC</th>
                                <th>FR</th>
                                <th>SATO2</th>
                                <th>TEMP</th>
                                <th>PESO</th>
                                <th>TALLA</th>
                            </tr>
                            <tr class="text-center" v-if="form.SignosVitales">
                                <td>{{ form.SignosVitales.Presion || '-' }}</td>
                                <td>{{ form.SignosVitales.Fc || '-' }}</td>
                                <td>{{ form.SignosVitales.Fr || '-' }}</td>
                                <td>{{ form.SignosVitales.Sato2 || '-' }}</td>
                                <td>{{ form.SignosVitales.Temp || '-' }}</td>
                                <td>{{ form.SignosVitales.Peso || '-' }}</td>
                                <td>{{ form.SignosVitales.Talla || '-' }}</td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- EXAMEN FISICO -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="2">EXAMEN FISICO:</th>
                            </tr>
                            <tr>
                                <th width="160">General:</th>
                                <td>{{ form.ExamenFisico.EFGeneral }}</td>
                            </tr>
                            <tr>
                                <th>Respiratorio:</th>
                                <td>{{ form.ExamenFisico.EFRespiratorio }}</td>
                            </tr>
                            <tr>
                                <th>Cardiovascular:</th>
                                <td>{{ form.ExamenFisico.EFCardiovascular }}</td>
                            </tr>
                            <tr>
                                <th>Abdomen:</th>
                                <td>{{ form.ExamenFisico.EFAbdomen }}</td>
                            </tr>
                            <tr>
                                <th>Neurologico:</th>
                                <td>{{ form.ExamenFisico.EFNeurologico }}</td>
                            </tr>
                            <tr>
                                <th>Genitourinario:</th>
                                <td>{{ form.ExamenFisico.EFGenitourinario }}</td>
                            </tr>
                            <tr>
                                <th>Otros:</th>
                                <td>{{ form.ExamenFisico.Otros }}</td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- DIAGNOSTICOS DE INGRESO -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="5">DIAGNOSTICOS INGRESO</th>
                            </tr>
                            <tr class="text-center">
                                <th width="80">CIE-10</th>
                                <th>DESCRIPCION</th>
                                <th width="35">D</th>
                                <th width="35">P</th>
                                <th width="35">R</th>
                            </tr>
                            <tr class="text-center" v-for="(item, key) in form.DiagnosticosIngreso" :key="key">
                                <td>{{ item.Codigo }}</td>
                                <td class="text-left">{{ item.Descripcion }}</td>
                                <td>
                                    <input type="radio" v-model="form.DiagnosticosIngreso[key].SubClasificacionCodigo" value="D" onclick="return false;">
                                </td>
                                <td>
                                    <input type="radio" v-model="form.DiagnosticosIngreso[key].SubClasificacionCodigo" value="P" onclick="return false;">
                                </td>
                                <td>
                                    <input type="radio" v-model="form.DiagnosticosIngreso[key].SubClasificacionCodigo" value="R" onclick="return false;">
                                </td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- EXAMENES AUXILIARES -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="5">EXAMENES AUXILIARES</th>
                            </tr>
                            <tr class="text-center">
                                <th width="80">CODIGO</th>
                                <th>DESCRIPCION</th>
                                <th width="200">AREA</th>
                                <th width="105">CANTIDAD</th>
                            </tr>
                            <tr class="text-center" v-for="(item, key) in form.ExamenesAuxiliares" :key="key">
                                <td>{{ item.Codigo }}</td>
                                <td class="text-left">{{ item.Descripcion }}</td>
                                <td>{{ item.Area }}</td>
                                <td>{{ item.Cantidad }}</td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- TRATAMIENTO -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="2">TRATAMIENTO</th>
                                <!-- <th width="35">
                                    <v-btn small icon color="primary" @click="form.ProcMedQuir.push('')">
                                        <v-icon small>mdi-plus</v-icon>
                                    </v-btn>
                                </th> -->
                            </tr>
                            <tr class="text-center" v-for="(item, key) in form.Tratamiento" :key="key">
                                <td width="35">{{ key+1 }}</td>
                                <td class="text-left">
                                    <!-- {{ item }} -->
                                    <input
                                        v-model="form.Tratamiento[key]"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Tratamiento.${key}`)
                                        }"
                                        :title="form.errors.get(`Tratamiento.${key}`) || '' "
                                    >
                                </td>
                                <!-- <th width="35">
                                    <v-btn small icon color="error" @click="form.Tratamiento.splice(key, 1)" tabindex="-1">
                                        <v-icon small>mdi-delete</v-icon>
                                    </v-btn>
                                </th> -->
                            </tr>
                        </table>
                    </v-col>
                    <!-- INTERCONSULTAS SOLICITADAS/REALIZADAS -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="2">INTERCONSULTAS SOLICITADAS/REALIZADAS</th>
                            </tr>
                            <tr class="text-center">
                                <th>ESPECIALIDAD</th>
                                <th width="200">MOTIVO</th>
                            </tr>
                            <tr class="text-center" v-for="(item, key) in form.Interconsultas" :key="key">
                                <td class="text-left">{{ item.Especialidad }}</td>
                                <td class="text-left">{{ item.Motivo }}</td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- PROCEDIMIENTOS MEDICOS - QUIRURGICOS QUE SE REALIZARON -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr class="text-center">
                                <th colspan="2">
                                    PROCEDIMIENTOS MEDICOS - QUIRURGICOS QUE SE REALIZARON
                                </th>
                                <th width="35">
                                    <v-btn small icon color="primary" @click="form.ProcMedQuir.push('')">
                                        <v-icon small>mdi-plus</v-icon>
                                    </v-btn>
                                </th>
                            </tr>
                            <tr class="text-center" v-for="(item, key) in form.ProcMedQuir" :key="key">
                                <td width="35">{{ key+1 }}</td>
                                <td class="text-left">
                                    <input
                                        v-model="form.ProcMedQuir[key]"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`ProcMedQuir.${key}`)
                                        }"
                                        :title="form.errors.get(`ProcMedQuir.${key}`) || '' "
                                    >
                                </td>
                                <td>
                                    <v-btn small icon color="error" @click="form.ProcMedQuir.splice(key, 1)" tabindex="-1">
                                        <v-icon small>mdi-delete</v-icon>
                                    </v-btn>
                                </td>
                            </tr>
                        </table>
                        <error-message :message="form.errors.get(`ProcMedQuir`)" />
                    </v-col>
                    <!-- DIAGNOSTICOS DE EGRESO -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th colspan="3">
                                    DIAGNOSTICOS EGRESO
                                </th>
                                <th colspan="3" class="text-center">
                                    <v-btn small icon color="primary" @click="dialogDx=true">
                                        <v-icon small>mdi-magnify</v-icon>
                                    </v-btn>
                                    <v-btn small icon color="primary" @click="onCopyDxIngreso()" title="Copiar DX ingreso">
                                        <v-icon small>mdi-content-copy</v-icon>
                                    </v-btn>
                                </th>
                            </tr>
                            <tr class="text-center">
                                <th width="80">CIE-10</th>
                                <th colspan="2">DESCRIPCION</th>
                                <th width="35">D</th>
                                <th width="35">P</th>
                                <th width="35">R</th>
                            </tr>
                            <tr class="text-center" v-for="(item, key) in form.DiagnosticosEgreso" :key="key">
                                <td>{{ item.Codigo }}</td>
                                <td class="text-left">{{ item.Descripcion }}</td>
                                <td width="35">
                                    <v-icon small icon color="error" @click="form.DiagnosticosEgreso.splice(key, 1)" tabindex="-1">mdi-delete</v-icon>
                                </td>
                                <td>
                                    <input type="radio" v-model="form.DiagnosticosEgreso[key].SubClasificacionCodigo" value="D">
                                </td>
                                <td>
                                    <input type="radio" v-model="form.DiagnosticosEgreso[key].SubClasificacionCodigo" value="P">
                                </td>
                                <td>
                                    <input type="radio" v-model="form.DiagnosticosEgreso[key].SubClasificacionCodigo" value="R">
                                </td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- DESTINO DE EGRESADO, FECHA ALTA -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th>DESTINO DE EGRESADO</th>
                                <th>FECHA DE ALTA</th>
                            </tr>
                            <tr class="text-center">
                                <td>
                                    <select
                                        v-model="form.IdDestinoAtencion"
                                        :class="{
                                            'input-cell input-cell-center': true,
                                            'input-invalid': form.errors.has(`IdDestinoAtencion`)
                                        }"
                                        @change="onDestinoAtencionChange()"
                                    >
                                        <option :value="null">---</option>
                                        <option
                                            v-for="(item, key) in meta.destinosAtencion"
                                            :key="key"
                                            :value="item.value"
                                        >{{item.text}}</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="datetime-local"
                                        v-model="form.FechaAlta"
                                        :class="{
                                            'input-cell input-cell-center': true,
                                            'input-invalid': form.errors.has(`FechaAlta`)
                                        }"
                                    >
                                </td>
                            </tr>
                        </table>
                    </v-col>
                    <!-- MEDICO -->
                    <v-col cols="12">
                        <table width="100%" border="1">
                            <tr>
                                <th width="80">MEDICO</th>
                                <td>
                                    {{ form.Medico }}
                                </td>
                            </tr>
                        </table>

                        <error-message :message="form.errors.get(`IdMedico`)" />
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn outlined v-if="form.IdHistoria"
                    color="info"
                    @click="onPrint()"
                >Imprimir</v-btn>
                <v-spacer></v-spacer>

                <v-btn outlined v-if="form.IdHistoria"
                    color="error"
                    @click="deleteHistoriaEmergencia()"
                    :loading="deleting"
                >Eliminar</v-btn>

                <v-btn outlined
                    color="primary"
                    @click="saveHistoriaEmergencia()"
                    :loading="saving"
                >{{form.IdHistoria? 'Actualizar': 'Generar'}}</v-btn>
            </v-card-actions>

            <!-- BUSCAR DIAGNOSTICOS -->

            <v-dialog v-model="dialogDx" width="420" scrollable persistent>
                <v-card>
                    <v-card-title>
                        BUSCAR DIAGNOSTICOS
                        <v-spacer></v-spacer>
                        <v-btn icon @click="dialogDx=false">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-card-title>
                    <v-card-text>
                        <BuscadorDiagnostico ref="BuscadorDiagnostico" @selected="handleBuscadorDiagnostico" />
                    </v-card-text>
                </v-card>
            </v-dialog>

        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        IdAtencion: {
            type: Number
        }
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'HISTORIA CLINICA DE EMERGENCIA',
            loading: false,
            saving: false,
            dialog: false,
            form: new Form( {
                IdHistoria: null,
                IdMedico: null,
                IdAtencion: null,
                Anamnesis: {},
                Antecedentes: null,
                Rams: null,
                Transfusiones: null,
                SignosVitales: {},
                ExamenFisico: {},
                DiagnosticosIngreso: [],
                ExamenesAuxiliares: null,
                Tratamiento: [],
                Interconsultas: null,
                ProcMedQuir: [],
                DiagnosticosEgreso: [],
                IdDestinoAtencion: null,
                FechaAlta: null,

                Medico: null,
            }),

            meta: {
                tiposReferencia: [],
                destinosAtencion: [],
                tiposAlta: [],
                condicionesAlta: [],
            },
            loadingMeta: false,
            loadedMeta: false,


            dialogDx: false,
            deleting: false,
        }
    },

    mounted() {
        // this.open()
    },

    methods: {
        onPrint() {
            window.open(`/emergencia/atenciones/${this.IdAtencion}/historia`,'_blank');
        },

        handleBuscadorDiagnostico({item}) {
            const findItem = this.form.DiagnosticosEgreso.find(x => x.Codigo==item.Codigo)
            if(findItem) {
                this.$toast('warning', 'El diagnostico ya se encuentra en la lista')
                return
            }

            this.form.DiagnosticosEgreso.push({
                IdDiagnostico: item.IdDiagnostico,
                Codigo: item.Codigo,
                Descripcion: item.Descripcion,
                SubClasificacionCodigo: 'D',
            })
            this.$toast('info', 'El diagnostico se encuentra a la lista')
        },

        onDestinoAtencionChange(){
            if(this.form.IdDestinoAtencion==null) {
                this.form.FechaAlta = null
            }else{
                this.form.FechaAlta = this.$moment().format('YYYY-MM-DDTHH:mm')
            }
        },

        open() {
            this.form.reset()
            this.form.clear()
            this.dialog = true
            if(!this.loadedMeta) this.getMeta()
            this.getHistoriaEmergencia()
        },

        close() {
            this.form.reset()
            this.form.clear()
            this.dialog = false
        },

        onCopyDxIngreso() {
            this.form.DiagnosticosEgreso = this.form.DiagnosticosIngreso.map(x => {
                return {
                    IdDiagnostico: x.IdDiagnostico,
                    Descripcion: x.Descripcion,
                    Codigo: x.Codigo,
                    SubClasificacionCodigo: x.SubClasificacionCodigo,
                }
            })
        },

        async getHistoriaEmergencia() {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/atenciones/${this.IdAtencion}/historia-emergencia`)
                let item = data.data
                item.FechaAlta = item.FechaAlta? this.$moment(item.FechaAlta).format('YYYY-MM-DDTHH:mm'): null
                this.form.fill(item)
                if(this.form.IdHistoria==null){
                    this.form.IdMedico = this.$user().IdMedico
                    this.form.Medico = this.$user().ApellidosNombres
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al cargar los datos de la historia clínica de emergencia.')
            } finally {
                this.loading = false
            }
        },

        async saveHistoriaEmergencia() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/emergencia/atenciones/${this.IdAtencion}/historia-emergencia`)
                if(this.form.IdHistoria==null){
                    this.$toast('success', 'Datos registrados.')
                    this.form.IdHistoria = data.data.IdHistoria
                }else {
                    this.$toast('success', 'Datos actualizados.')
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al cargar los datos de la historia clínica de emergencia.')
            } finally {
                this.saving = false
            }
        },

        async deleteHistoriaEmergencia() {
            try {
                this.deleting = true
                const {data} = await this.form.delete(`/emergencia/atenciones/${this.IdAtencion}/historia-emergencia`)
                this.$toast('info', 'Datos eliminados.')
                this.close()
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al borrar los datos de la historia.')
            } finally {
                this.deleting = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAltaForm'
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    },
}
</script>


<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        /* text-align-last:center !important; */
    }

    .input-cell-center {
        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }

    @media print {
        .imprimir {
            display: block !important;
        }
    }

</style>
