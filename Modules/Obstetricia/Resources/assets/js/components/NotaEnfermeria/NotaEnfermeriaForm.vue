<template>
    <v-dialog v-model="dialog" width="580" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="6">
                        <v-text-field label="Fecha" type="date" v-model="form.FechaApertura" outlined dense
                            style="background-color: white; margin-right: 20px;">
                        </v-text-field>
                    </v-col>
                    <v-col cols="6">
                        <v-text-field label="Hora" type="time" v-model="form.HoraApertura" outlined dense
                            style="background-color: white;">
                        </v-text-field>
                    </v-col>
                </v-row>

                <v-row dense v-if="action == 'create'">
                    <v-col cols="12">
                        <strong>Servicio:</strong>
                        <span class="patient-text">
                            {{ servicio }}
                        </span>
                    </v-col>
                    <v-col cols="12">
                        <strong>Obstetro(a) de turno:</strong>
                        <span class="patient-text">
                            {{ empleado }}

                        </span>
                    </v-col>
                </v-row>

                <v-card outlined class="my-custom-card" v-if="action == 'cerrarnota'">
                    <v-card-title class="text-h6" style="background-color: #19c3d5; color: #ffffff; padding: 10px;">
                        ¿Confirma el cierre de esta nota de obstetricia?
                    </v-card-title>
                    <v-card-text>
                        <v-container>
                            <v-row dense>
                                <v-col cols="12" class="d-flex align-center">
                                    <strong class="mr-2">Paciente:</strong>
                                    <span class="patient-text">{{ paciente }}</span>
                                </v-col>
                                <v-col cols="12" class="d-flex align-center">
                                    <strong class="mr-2">Obstetro(a) de turno:</strong>
                                    <span class="patient-text">{{ this.form.IdResponsablee }}</span>
                                </v-col>
                                <v-col cols="12" class="mt-n4 mb-2">
                                    <v-checkbox v-model="form.CierreFinal" label="Es nota de obstetricia final" class="custom-checkbox" hide-details
                                        :true-value="true" :false-value="false" @change="onCierreFinalChange" />
                                </v-col>
                                <v-col cols="12">
                                    <v-autocomplete dense outlined clearable label="Obstetro(a) que releva"
                                        hide-details="auto" :items="meta.enfermeros" v-model="form.IdMedico"
                                        :error="form.errors.has('IdMedico')"
                                        :error-messages="form.errors.get('IdMedico')"
                                        :disabled="form.CierreFinal"></v-autocomplete>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-card-text>
                </v-card>

                <v-alert dense outlined 
                    type="error"
                    class="mt-1" 
                    v-if="this.form.errors.has('message')" 
                    icon="mdi-alert">
                    {{ this.form.errors.get('message') }}
                </v-alert>

            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                    :disabled="loadingForm">
                    <v-icon left>fa-lock-open</v-icon>
                    ABRIR</v-btn>

                <v-btn color="warning" @click="onSubmit()" v-if="action == 'cerrarnota'" :loading="saving"
                    :disabled="loadingForm">
                    <v-icon left>fa-lock</v-icon>
                    CERRAR NOTA</v-btn>

                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                    :disabled="loadingForm">
                    <v-icon left>fa-lock-open</v-icon>
                    ELIMINAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
<script>

import { mapState } from 'vuex'
import moment from "moment";

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },


    data() {
        return {
            icon: 'mdi-clipboard-edit-outline theme--lighte',
            // idnota: '',
            paciente: '',
            servicio: '',
            empleado: '',
            title: '',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            apiResource: '/obstetricia/notas-obstetricia',
            contenido: '',
            today: this.getTodayDate(),

            // current: this.getCurrentTime(), // Variable para almacenar la hora actual
            form: new Form({
                FechaApertura: this.getTodayDate(),
                FechaCierre: this.getTodayDate(),
                IdResponsablee: null,
                IdNota: null,
                IdAtencion: null,
                IdMedico: null,
                CierreFinal: false,
                IdServicio: null,
                // HoraApertura: null,
                HoraApertura: this.obtenghoraactual(),
                HoraCierre: this.obtenghoraactual(),
            }),
            meta: {
                enfermeros: [],

            },
            index: null,
            action: null,
        }
    },

    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        }),

        edadDias() {
            let tipoEdad = this.ingreso.IdTipoEdad
            let edad = this.isNull(this.ingreso.Edad) ? 0 : parseInt(this.ingreso.Edad)
            if (isNaN(edad)) edad = 0

            if (!this.isNull(tipoEdad)) {
                if (tipoEdad == 1) { //anios
                    return edad * 365
                }
                if (tipoEdad == 2) { //mes
                    return edad * 30
                }
                if (tipoEdad == 3) { //dias
                    return edad
                }
            }
            return 0
        },

        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
    },

    mounted() {
        // Llama al método cuando el componente se monte
        const id = this.$route.params.id; // Supongo que el ID del paciente viene de los parámetros de la ruta
        // console.log('ID obtenido de la ruta:', id); // Verifica el ID en la consola
        this.obtengonombrepaciente(id);
        this.obtengoNombreServicio(id);
        this.obtenerNombreUsuario();

    },
    methods: {
        onCierreFinalChange() {
            if (this.form.CierreFinal) {
                this.form.IdMedico = null;
            }
        },
        clickCrud(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = [...this.items].filter(ne => ne.IdAtencion == this.IdAtencion).sort((a, b) => b.IdNota - a.IdNota)[0] || {
                    IdAtencion: this.IdAtencion,
                    //se agrego
                    IdServicio: this.ServicioIngreso
                }
            }

            const ingreso = {
                IdTipoEdad: this.Atencion.IdTipoEdad,
                Edad: this.Atencion.Edad,
                IdTipoSexo: this.Atencion.Paciente.IdTipoSexo
            }
            this.$emit('click:crud', { action, item, index, ingreso })
        },

        getTodayDate() {
            const today = new Date();
            const day = String(today.getDate()).padStart(2, '0');
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const year = today.getFullYear();
            return `${year}-${month}-${day}`;
        },

        // async getData() {
        //     try {
        //         this.loading = true
        //         const params = {
        //             IdAtencion: this.IdAtencion,
        //             IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion
        //         }
        //         console.log('IdAtencionn:', this.IdAtencion);
        //         console.log('IdEmerHosppp:', this.Atencion.EmerHosp?.Atencion.IdAtencion);

        //         const { data } = await this.form.get(this.apiResource, { params })
        //         this.items = data.data
        //         this.itemsLoaded = true
        //         // let countAbierto = 0;
        //         // let countCerrado = 0;
        //         // this.items.forEach(item => {
        //         //     if (item.Estado.toLowerCase() === "abierto") {
        //         //         countAbierto++;
        //         //     } else if (item.Estado.toLowerCase() === "cerrado") {
        //         //         countCerrado++;
        //         //     }
        //         // });
        //         // this.controlestadoabierto = countAbierto
        //         // this.controlestadocerrado = countCerrado
        //     } catch (error) {
        //         console.error(error.message)
        //         this.$toast('error', error.message)
        //     } finally {
        //         this.loading = false
        //     }
        // },
        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion

                }
                // Agregar el console.log aquí para ver los valores de IdAtencion
                console.log('IdAtencionnn:', this.IdAtencion);
                console.log('IdEmerHospnn:', this.Atencion.EmerHosp?.Atencion.IdAtencion);
                const { data } = await this.form.get(this.apiResource, { params })
                this.items = data.data
                this.itemsLoaded = true
                let countAbierto = 0;
                let countCerrado = 0;

                this.controlestadoabierto = countAbierto
                this.controlestadocerrado = countCerrado
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        rangeStr(vn) {
            let range = this.rangeArr(vn)

            if (range.length > 0) {
                return '[' + range.join(' - ') + ' ]'
            }
            return ''
        },

        rangeArr(vn) {
            let range = []
            if (vn) {
                range = [
                    parseInt(vn.ValorNormalMinimo),
                    parseInt(vn.ValorNormalMaximo),
                ]
            }
            return range
        },

        convertirFecha(fecha) {
            const fechaObj = new Date(fecha);
            const año = fechaObj.getFullYear();
            const mes = ('0' + (fechaObj.getMonth() + 1)).slice(-2);
            const dia = ('0' + fechaObj.getDate()).slice(-2);
            return `${año}-${mes}-${dia}`;
        },

        async open({ action = 'create', item = null, index = null, mensaje = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.contenido = mensaje
            let horaActual = this.obtenghoraactual();

            if (action === 'create') {
                this.form.HoraApertura = horaActual;
                this.form.HoraCierre = horaActual;
                this.form.IdServicio = item.IdServicio;
                this.form.IdResponsablee = item.IdResponsablee;
                console.log('item', item)
            }
            else if (action === 'cerrarnota') {
                this.form.HoraApertura = horaActual;
                this.form.HoraCierre = horaActual;
                this.form.IdResponsablee = item.IdResponsablee;

            }
            await this.getMeta()
            if (action === 'create') {
                this.idnota = item.IdNota
                this.form.IdAtencion = item.IdAtencion
                this.form.IdSignoVital = item.IdSignoVital
                this.FechaApertura = item.FechaApertura
                this.form.IdServicio = item.IdServicio
                this.form.IdResponsablee = item.IdResponsablee;
                this.title = 'NOTA DE OBSTETRICIA - ' + this.paciente
                console.log('item', item)
            }

            else if (action === 'cerrarnota') {
                this.title = 'NOTA DE OBSTETRICIA - ' + this.paciente
                this.idnota = item.IdNota
                this.FechaApertura = item.FechaCierre
                this.IdResponsablee = item.IdResponsablee
                console.log('item---->', item)
                // this.FechaApertura = item.FechaApertura;  // Fecha de apertura original
                // this.FechaCierre = item.FechaCierre;  // Fecha de cierre se establece a la hora actual
            }
            else {
                //action eliminar
                this.idnota = item.IdNota
                this.title = 'NOTA DE OBSTETRICIA - ' + this.paciente
                this.form.HoraApertura = horaActual;
                this.form.HoraCierre = horaActual;
                console.log("fecha", this.convertirFecha(item.FechaApertura))
                // this.form.FechaApertura = this.convertirFecha(item.FechaApertura)
                // if (item) {
                //     this.form.fill(JSON.parse(JSON.stringify(item))); // Asegurarse de clonar el objeto si es necesario
                // }
            }
        },

        // async obtengonombrepaciente(id) {
        //     axios.get(`/obstetricia/get_nombre_paciente/${id}`).then(response => {
        //         let rpta = response.data[0].paciente
        //         let segundonombre = (rpta.SegundoNombre != null) ? rpta.SegundoNombre : '';
        //         let tercernombre = (rpta.TercerNombre != null) ? rpta.TercerNombre : '';
        //         let nombrepaciente = rpta.ApellidoPaterno + ' ' + rpta.ApellidoMaterno + ' ' + rpta.PrimerNombre + ' ' + segundonombre + ' ' + tercernombre
        //         console.log('nombrepaciente===>', nombrepaciente); // Puedes imprimir la respuesta del servidor en la consola
        //         this.paciente = nombrepaciente;
        //     })
        //         .catch(error => {
        //             // Manejar errores en la solicitud
        //             console.error('Error al eliminar detalle:', error);
        //         });
        // },
        async obtengonombrepaciente(id) {
            axios.get(`/obstetricia/get_nombre_paciente/${id}`).then(response => {
                let rpta = response.data[0].paciente;
                let primerNombre = rpta.PrimerNombre || '';
                let apellidoMaterno = rpta.ApellidoMaterno || '';

                let nombrepaciente = primerNombre + ' ' + apellidoMaterno;
                console.log('nombrepaciente===>', nombrepaciente);
                this.paciente = nombrepaciente;
            })
                .catch(error => {
                    console.error('Error al obtener el nombre del paciente:', error);
                });
        },

        async obtengoNombreServicio(id) {
            try {
                console.log('Solicitando nombre del servicio para ID:', id);
                const response = await axios.get(`/obstetricia/get_nombre_servicio/${id}`);
                console.log('Respuesta del servidor:', response.data);

                if (response.data && response.data.Nombre) {
                    console.log('Nombre del servicio obtenido:', response.data.Nombre);
                    this.servicio = response.data.Nombre;
                } else {
                    console.warn('No se encontró el nombre del servicio.');
                    this.servicio = 'Servicio desconocido';
                }
            } catch (error) {
                console.error('Error al obtener el nombre del servicio:', error);
                this.servicio = 'Error al cargar el servicio';
            }
        },

        async obtenerNombreUsuario() {
            try {
                const response = await axios.get('/obstetricia/get_nombre_usuario');
                if (response.data && response.data.nombreCompleto) {
                    this.empleado = response.data.nombreCompleto;
                } else {
                    console.warn('No se encontró la información del usuario.');
                    this.empleado = null;
                }
            } catch (error) {
                console.error('Error al obtener los datos del usuario:', error);
                this.empleado = null;
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdNota}`
                if (this.action == 'create') {

                    const idAtencion = this.form.IdAtencion;
                    console.log('idAtencion', idAtencion)
                    //return
                    const response = await axios.get(`/obstetricia/obtenerultimafecha_apertura/${idAtencion}`);
                    const fechaFormulario = moment(this.form.FechaApertura + ' ' + this.form.HoraApertura);
                    const fechaUltima = response.data.FechaCierre ? moment(response.data.FechaCierre) : null;
                    const fechaActual = moment();
                    console.log("response:", response.data);
                    console.log("Fecha ultima:", fechaUltima ? fechaUltima.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                    console.log("Fecha actual:", fechaActual ? fechaActual.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                    console.log("Fecha formulario:", fechaFormulario ? fechaFormulario.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                    if ((fechaUltima === null || fechaFormulario.isAfter(fechaUltima)) && fechaFormulario.isBefore(fechaActual)) {
                        const { data } = await this.form.submit(method, url);
                        this.$toast('success', 'Nota del paciente registrada!');
                        this.$emit('submited', { action: this.action, item: data.data, index: this.index });
                        this.close();
                    } else {
                        this.$toast('error', 'La fecha y hora apertura debe ser mayor o posterior a la última fecha de cierre registrada y no mayor a la fecha actual.');
                        return;
                    }
                    // Acciones para el caso 'create'

                } else if (this.action == 'cerrarnota') {
                    console.log('-===->', this.form)
                    if (!this.form.CierreFinal && !this.form.IdMedico) {
                        this.$toast('error', 'Seleccione al obstetro(a) que continuará la atención');
                        return;
                    }
                    this.saving = true;
                    try {
                        const idAtencion = this.form.IdNota;
                        // Obtener la fecha de apertura
                        const fechaAperturaResponse = await axios.get(`/obstetricia/fechaapertura/${this.idnota}`);
                        const fechaApertura = fechaAperturaResponse.data.FechaApertura
                            ? moment(fechaAperturaResponse.data.FechaApertura)
                            : null;
                        console.log("Fecha de apertura obtenida:", fechaApertura ? fechaApertura.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                        if (!fechaApertura) {
                            this.$toast('error', 'No se pudo obtener la fecha de apertura.');
                            return;
                        }
                        const fechaCierre = moment(`${this.form.FechaApertura} ${this.form.HoraApertura}`, "YYYY-MM-DD HH:mm");
                        const fechaActual = moment();
                        if (!fechaCierre.isAfter(fechaApertura)) {
                            this.$toast('error', 'La fecha de cierre debe ser posterior a la fecha de apertura.');
                            return;
                        }
                        if (fechaCierre.isAfter(fechaActual)) {
                            this.$toast('error', 'La fecha de cierre no puede ser posterior a la fecha y hora actuales.');
                            return;
                        }
                        // Obtener la fecha de intervención
                        const fechaIntervencionResponse = await axios.get(`/obstetricia/obtenerfechaintervencion/${this.idnota}`);
                        if (fechaIntervencionResponse.data.FechaRegistro !== "") {
                            console.log("fehca inter", fechaIntervencionResponse)
                            const fechaIntervencion = fechaIntervencionResponse.data.FechaRegistro
                                ? moment(fechaIntervencionResponse.data.FechaRegistro)
                                : null;
                            console.log("Fecha de intervencion obtenida:", fechaIntervencion ? fechaIntervencion.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                            if (!fechaCierre.isSameOrAfter(fechaIntervencion)) {
                                this.$toast('error', 'La fecha de cierre debe ser posterior a la última fecha de intervención/evaluación.');
                                return;
                            }
                        }

                        // Obtener la fecha de evaluacion
                        const fechaEvaluacionResponse = await axios.get(`/obstetricia/obtenerfechaevaluacion/${this.idnota}`);
                        if (fechaEvaluacionResponse.data.FechaRegistro !== "") {
                            console.log("fehca inter", fechaEvaluacionResponse)
                            const fechaEvaluacion = fechaEvaluacionResponse.data.FechaRegistro
                                ? moment(fechaEvaluacionResponse.data.FechaRegistro)
                                : null;
                            console.log("Fecha de intervencion obtenida:", fechaEvaluacion ? fechaEvaluacion.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                            if (!fechaCierre.isSameOrAfter(fechaEvaluacion)) {
                                this.$toast('error', 'La fecha de cierre debe ser posterior a la última fecha de intervención/evaluación.');
                                return;
                            }
                        }

                        const response = await axios.post('/obstetricia/notas-obstetricia/cerrar-nota', {
                            idnota: this.idnota,
                            FechaApertura: this.form.FechaApertura,
                            HoraApertura: this.form.HoraApertura,
                            IdMedico: this.form.IdMedico,
                        });
                        this.$toast('success', response.data.message);
                        this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                        this.close();
                    } catch (error) {
                        this.$toast('error', error.message);
                    } finally {
                        this.saving = false;
                    }
                } else if (this.action == 'delete') {
                    try {
                        await axios.get(`/obstetricia/notas-obstetricia/eliminar-nota/${this.idnota}`)
                            .then(response => {
                                this.$toast('success', response.data.message)
                                this.$emit('submited', { action: this.action, item: response.data, index: this.index })
                            })
                        this.close()
                    } catch (error) {
                        this.$toast('error', error.message)
                    } finally {
                        this.saving = false
                    }
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        validofechaApertura() {
            if (this.form.HoraApertura !== "") {
                this.form.HoraApertura = '';
            }
            let fechaCierre = moment(this.form.FechaCierre, "YYYY-MM-DD");
            let fechaApertura = moment(this.form.FechaApertura, "YYYY-MM-DD");
            let fechaSistema = moment().startOf('day');
            console.log("Fecha de cierre:", fechaCierre.format("YYYY-MM-DD"));
            console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
            console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));
            if (!fechaCierre.isValid() || !fechaApertura.isValid()) {
                console.error("Las fechas no son válidas.");
                this.$toast('error', 'Las fechas ingresadas no son válidas.');
                return;
            }
            if (fechaApertura.isBefore(fechaCierre, 'day')) {
                this.form.FechaApertura = '';
                console.log("La fecha de apertura es menor a la fecha de cierre.");
                this.$toast('error', 'La fecha de apertura debe ser igual o mayor a la fecha del cierre anterior.');
            } else if (fechaApertura.isAfter(fechaSistema, 'day')) {
                this.form.FechaApertura = '';
                console.log("La fecha de apertura es mayor a la fecha del sistema.");
                this.$toast('error', 'La fecha de apertura no debe ser mayor a la fecha del sistema.');
            } else {
                console.log("Las fechas son válidas.");
            }
        },

        obtenghoraactual() {
            let ahora = new Date();
            let horas = ahora.getHours();
            let minutos = ahora.getMinutes();
            if (horas < 10) {
                horas = '0' + horas;
            }
            if (minutos < 10) {
                minutos = '0' + minutos;
            }
            let horaActual = horas + ':' + minutos;
            return horaActual;
        },

        validohora() {
            let horaval = this.form.HoraApertura;
            if (horaval != this.obtenghoraactual()) {
                this.form.HoraApertura = this.obtenghoraactual();
            };
        },
        validohoracierre() {
            let horaval = this.form.HoraCierre;
            if (horaval != this.obtenghoraactual()) {
                this.form.HoraCierre = this.obtenghoraactual();
            };
        },
        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: 'getMetaEnfermeroForm',
                };
                const { data } = await this.form.get('/common', { params });
                if (data.enfermeros) {
                    this.meta.enfermeros = data.enfermeros;
                    // this.loadedMeta = true;
                } else {
                    console.error('Error fetching obstetros:', data);
                    this.$toast('error', 'Error al obtener los meta datos');
                }
                // this.loadedMeta = true;

            } catch (error) {
                console.error(error.message);
                this.$toast('error', 'Error al obtener los meta datos');
            } finally {
                this.loadingMeta = false;
            }
        },
        async fnenegermeros() {
            let medicoId = this.form.IdMedico
            const params = { service: "getMetaEnfermeroForm", medicoId };
            const { data } = await this.form.get("/obstetricia/getMetaEnfermeroForm", { params });
            this.meta.enfermeros = data;
        },
    }
}
</script>
<style scoped>
.message-box {
    background-color: #f0f0f0;
    /* Example background color */
    border-radius: 10px;
    /* Rounded corners */
    padding: 20px;
    display: flex;
    /* Enable flexbox for positioning */
    flex-direction: column;
    /* Arrange content vertically */
    align-items: center;
    /* Center content horizontally */
    position: relative;
    /* For positioning the tip */
}

.message-content {
    font-size: 16px;
    line-height: 1.5;
    background-color: white;
    /* Set background color for contrast */
    padding: 15px;
    /* Add padding around the text */
    border-radius: 8px;
    /* Rounded corners for the content area */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    /* Subtle shadow */
}

.message-box::after {
    content: '';
    position: absolute;
    /* Adjust position based on desired corner */
    bottom: -20px;
    /* Bottom-right corner */
    right: -20px;
    /* Right-bottom corner */
    width: 30px;
    /* Width of the tip */
    height: 30px;
    /* Height of the tip */
    background-color: #f0f0f0;
    /* Match the message box color */
    transform: rotate(45deg);
    /* Angle of the tip */
}

/* .v-btn .v-icon {
    margin-right: 10px;
    /* Adjust spacing as needed
} */

.message-content {
    color: #4B4B4B;
    /* Gris plomo */
}

.message-content .content-text {
    color: #4B4B4B;
    /* Gris plomo */
}

.message-content .patient-text {
    color: #4B4B4B;
    /* Gris plomo */
    font-weight: bold;
}
.input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }

.custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
}
</style>
