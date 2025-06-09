<template>
    <v-card outlined :loading="loadingItems">
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>

            <!-- <v-btn small color="primary" class="ml-3" icon @click="clickCrud('create', null)">
                <v-icon>mdi-plus</v-icon>
            </v-btn> -->
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>

        <v-card-text class="pa-0 cupos-scroll">
            <template v-for="(item, key) in citasInCupos">
                <v-menu offset-x max-width="15rem" @input="getDate()">
                    <template v-slot:activator="{ on, attrs }">
                        <v-card flat tile :key="`item-${key}`" :color=getColorCita(item) v-bind="attrs"
                            v-on="on">
                            <v-row no-gutters class="pa-1">
                                <v-col cols="12" class="d-flex justify-space-between align-center">
                                    <template>
                                        <v-btn small text class="ma-0 font-weight-medium font-custom control-label"
                                            v-bind="attrs" v-on="on">
                                            <div>{{ key + 1 }}</div>
                                            <v-icon small color="primary">mdi-clock-time-three-outline</v-icon>
                                            {{ `${item.HoraInicio} - ${item.HoraFin}` }}
                                        </v-btn>
                                        
                                    </template>
                                    <v-chip x-small color="primary" right text-color="white" v-if="item.Atendido">
                                        Atendido
                                    </v-chip>
                                </v-col>
                                <v-col cols="12">
                                    <span v-if="item.IdCita">
                                        <span>{{ item.ApellidosNombres }}</span>
                                    </span>
                                    <span v-else>.{{item?.Ocupado == '1' ? 'Ocupado Por: '+(item.NombreEmpleado) :''}}</span>
                                </v-col>
                                <v-col cols="12">
                                    <span v-if="item.IdCita">
                                        <span class="mr-3">N° Archivo: {{ item.NroHistoria }}</span>
                                        <span class="mr-3">C: {{ item.IdCuenta }}</span>
                                        <span class="mr-3"> {{ item.TipoFinanciamiento }}</span>
                                        <v-chip x-small color="orange"
                                            text-color="white"
                                            v-if="item.EsCitaAdicional"
                                        >
                                            <v-icon left small> mdi-star</v-icon>
                                            Adicional
                                        </v-chip>
                                    </span>
                                    <span v-else>.</span>
                                </v-col>
                            </v-row>
                        </v-card>
                        <v-divider class="ma-0" :key="`line-${key}`" color="#E0E0E0"></v-divider>
                    </template>
                    <v-list dense class="py-0" v-if="!loadingItems">
                        <v-list-item @click="clickCrud('create', item)"
                            v-if="item.IdCita == null && $can('AdmisionCE', 'A') && item.Ocupado == undefined ">
                            <v-icon small left class="primary--text">mdi-plus</v-icon>
                            <v-list-item-title class="primary--text">Nuevo</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="clickCrud('transfer', item)"
                            v-if="item.IdCita == null && $can('AdmisionCE', 'A') && item.Fecha>=now /*$moment(item.Fecha+' '+item.HoraInicio).format('YYYY-MM-DD HH:mm')>=hoy*/ &&  item.Ocupado == undefined" >
                            <v-icon small left class="warning--text">mdi-sort-calendar-descending</v-icon>
                            <v-list-item-title class="warning--text">Asignar Cita</v-list-item-title>
                        </v-list-item>
                        <!-- agregado para  que el usuario que genero el cupo tenga habilitada la opcion -->
                        <v-list-item @click="clickCrud('create', item, 1)"
                            v-if="item.IdCita == null && $can('AdmisionCE', 'A') && item.Ocupado == '1' && item.IdEmpleado == $user().IdEmpleado">
                            <v-icon small left class="primary--text">mdi-plus</v-icon>
                            <v-list-item-title class="primary--text">Nuevo</v-list-item-title>
                        </v-list-item>
                        <!-- fin -->
                        <v-list-item @click="clickCrud('show', item)"
                            v-if="isNotNull(item.IdCita) && $can('AdmisionCE', 'C')">
                            <v-icon small left>mdi-eye</v-icon>
                            <v-list-item-title>Ver</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="clickCrud('edit', item)"
                            v-if="isNotNull(item.IdCita) && false && $can('AdmisionCE', 'M')">
                            <v-icon class="success--text" small left>mdi-pencil</v-icon>
                            <v-list-item-title class="success--text">Editar</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="clickCrud('delete', item)"
                            v-if="isNotNull(item.IdCita) && $can('AdmisionCE', 'E') && item.Fecha>=now">
                            <v-icon class="error--text" small left>mdi-delete</v-icon>
                            <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="goTicket(item)" v-if="isNotNull(item.IdCita) && $can('AdmisionCE', 'C')">
                            <v-icon class="primary--text" small left>mdi-printer</v-icon>
                            <v-list-item-title class="primary--text">Ticket</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-menu>
            </template>
        </v-card-text>

        <v-card-actions v-if="showBtnAdicional">
            <v-spacer></v-spacer>

            <v-btn small outlined color="primary" @click="clickCrud('create', citaAdicional)">
                <v-icon>mdi-plus</v-icon>&nbsp;ADICIONAL
            </v-btn>
        </v-card-actions>

        <AdmisionForm ref="AdmisionForm" @submited="submited" />
        <BuscarCita ref="BuscarCita" :programcion="programacion"/>
        <PrintTicket ref="PrintTicket" />
    </v-card>
</template>

<script>
import AdmisionForm from '@moduleCE/components/Admision/AdmisionForm.vue'
import PrintTicket from '@moduleCE/components/Admision/PrintTicket.vue'
import BuscarCita from './BuscarCita.vue'


export default {
    props: {
        value: { type: Array }
    },

    components: {
        AdmisionForm,
        PrintTicket,
        BuscarCita
    },

    props: {
        programacion: { type: Object, default: () => null }
    },

    data() {
        return {
            icon: 'mdi-calendar',
            title: 'CITAS',

            loadingItems: false,
            // cupos: [],
            citas: [],
            ocupados: [],
            now: null//this.$moment().format('YYYY-MM-DD HH:mm')
        }
    },

    computed: {
        citasTipoProcedimiento() {
            return false
        },

        showBtnAdicional() {
            //let now = this.$moment().format('HH:mm')
            return this.cupos.length > 0 && !this.citasInCupos.some(item => item.IdCita == null)
            /*return this.cupos.length > 0 && !this.citasInCupos.some(item => {
                return this.$moment(item.HoraInicio,'HH:mm').format('HH:mm') >= now && item.IdCita == null
            })*/
        },

        citasInCupos() {
            if (this.citas?.length == 0) return this.cupos;
            return this.cupos.map(item => {
                const cita = this.citas.find(cita => cita.Fecha == item.Fecha && cita.HoraInicio == item.HoraInicio)
                const ocupado = this.ocupados.find(ocupado => ocupado.Fecha == item.Fecha && ocupado.HoraInicio == item.HoraInicio) // agreagado
                return cita ? cita : (ocupado ?? item) // agreagado
                //return cita ?? item
            })
        },

        cupos() {
            if (this.programacion == null || this.programacion.length == 0) {
                return []
            }

            let fechaInicio = this.$moment(`${this.programacion.Fecha} ${this.programacion.HoraInicio}`)
            let fechaFin = this.$moment(`${this.programacion.Fecha} ${this.programacion.HoraFin}`)
            let items = []
            let duracion = parseInt(this.programacion.TiempoPromedioAtencion)

            while (fechaInicio.isBefore(fechaFin)) {
                items.push({
                    IdCita: null,
                    IdProgramacion: this.programacion.IdProgramacion,
                    Fecha: fechaInicio.format('YYYY-MM-DD'),
                    HoraInicio: fechaInicio.format('HH:mm'),
                    HoraFin: fechaInicio.add(duracion, 'minutes').format('HH:mm'),

                    IdMedico: this.programacion.IdMedico,
                    IdServicio: this.programacion.IdServicio,
                    SincronizaLab: this.programacion.SincronizaLab,
                    IdEspecialidad: this.programacion.IdEspecialidad,
                })
            }
            return items
        },

        citaAdicional(){
            if (this.programacion == null || this.programacion.length == 0) {
                return new Object()
            }
            let duracion = parseInt(this.programacion.TiempoPromedioAtencion)
            let fechaInicio = this.$moment(`${this.programacion.Fecha} ${this.programacion.HoraFin}`)
            return {
                EsCitaAdicional: true,
                IdProgramacion: this.programacion.IdProgramacion,
                HoraInicio: fechaInicio.format('HH:mm'),
                HoraFin:  fechaInicio.add(duracion, 'minutes').format('HH:mm'),
            }
        }
    },

    created() {
        this.citaSocket()
        this.cupoSocket()
        
    },
    beforeDestroy() {
        Echo.leave("cita");
        Echo.leave("cupo");        
    },

    methods: {
        getDate(){
            //this.hoy = this.$moment().format('YYYY-MM-DD HH:mm')
            this.now = this.$moment().format('YYYY-MM-DD')
        },

        citaSocket() {
            Echo.private('cita').listen(".cita", (e) => {
                this.displayEvent(e);
            });
        },
        displayEvent(data) {

            if(this.programacion?.IdProgramacion == data.cita.IdProgramacion){
                if(data.cita.EsCitaAdicional){
                    this.$emit('updateCupo', data.cita, data.action)
                    return false;
                }
                if(data.action == 'create'){
                    const index = this.citas.findIndex(x => x.IdProgramacion==data.cita.IdProgramacion && x.Fecha==data.cita.Fecha && x.HoraInicio==data.cita.HoraInicio && x.HoraFin==data.cita.HoraFin)
                    if(index >= 0)this.citas.splice(index, 1)
                    this.citas.push(data.cita)
                }else if(data.action == 'delete'){
                    const indexDelete = this.citas.findIndex(x => x.IdCita==data.cita.IdCita)
                    if(indexDelete >= 0)this.citas.splice(indexDelete, 1)
                }
                this.$emit('updateCupo',data.cita, data.action)
            }  
        },
        cupoSocket() {
            Echo.private('cupo').listen(".cupo", (e) => {
                this.displayEventCupo(e);
            });
        },
        displayEventCupo(event) {

            const data = event.data
            if(this.programacion?.IdProgramacion == data.IdProgramacion){
                const action = data.action // verifica action del modal
                if (action == 'abrir') {
                    data.Ocupado = '1'
                    data.NombreEmpleado = event.nombreEmpleado
                    this.citas.push(data)
                }else if(action == 'cerrar'){
                    // eliminamos cupo que se encuentra en las citas
                    const index = this.citas.findIndex(x => x.IdProgramacion==data.IdProgramacion && x.Fecha==this.$moment(data.Fecha).format('YYYY-MM-DD') && x.HoraInicio==data.HoraInicio && x.HoraFin==data.HoraFin)
                    index >= 0 ? this.citas.splice(index, 1) : ''
                    // eliminamos cupo de la lista de cupos
                    const index2 = this.ocupados.findIndex(x => x.IdProgramacion==data.IdProgramacion && x.Fecha==this.$moment(data.Fecha).format('YYYY-MM-DD') && x.HoraInicio==data.HoraInicio && x.HoraFin==data.HoraFin)
                    index2 >= 0 ? this.ocupados.splice(index2, 1) : ''                    
                }
            }   
        },

        goTicket(item) {
            this.$refs.PrintTicket.open(item.IdAtencion)
        },

        async clickCrud(action, item, ocupado) {
            // registro cupo y lanzo websocket  
            if ((action=='create' || action=='transfer') && ocupado != 1 && !item.EsCitaAdicional) {
                
                if(!await this.ocuparLiberarCupo(item,'abrir'))return
                if (action=='transfer'){
                    await this.$refs.BuscarCita.open(this.programacion, item);
                    return
                }
            }
         

            this.$refs.AdmisionForm.open({ action: action, item: item})
        },

        // goTicket(item) {
        //     window.open(`/externa/atenciones/${item.IdAtencion}/ticket`, '_blank')
        // },

        openFormCita(cupo) {

            console.log({
                cupo,
                programacion: this.programacion
            })

            if (cupo.Cita == null) {
                const cita = {
                    IdCita: null,
                    Fecha: cupo.Fecha,
                    HoraInicio: cupo.HoraInicio,
                    HoraFin: cupo.HoraFin,
                    IdProgramacion: cupo.IdProgramacion,

                    IdMedico: this.programacion.IdMedico,
                    IdServicio: this.programacion.IdServicio,
                    IdEspecialidad: this.programacion.IdEspecialidad,
                }
                this.$refs.CitaForm.open({ action: 'create', item: cita })
            } else {
                this.$refs.CitaForm.open({ action: 'update', item: cupo.Cita })
            }
        },
        async ocuparLiberarCupo(item,action){
            try {
                const data = await axios.post(`/externa/admisiones/evento/message`,{
                    ...item, 'action':action 
                })
                if(data.data.message){
                    return true
                }else{
                    this.$toast('info', 'Cupo Ocupado!!')
                    return false
                }
                
            } catch (error) {
                console.error(error)
                this.$toast("error", error.message);
                if (error.response && error.response.status == 419) {
                    window.location.reload(true);
                }           
                //return false
            }
        },

        async getCitas(IdProgramacion) {
            await this.cuposOcupados(IdProgramacion);
            try {
                this.loadingItems = true
                const params = {
                    IdProgramacion: IdProgramacion,
                }

                const { data } = await axios.get('/externa/citas/buscar/citas', { params })
                this.$emit('input', data.data)
                this.citas = data.data
                this.ocupados.forEach(element =>{ // agrego los ocupados como si fueran citas
                    this.citas.push(element);
                })
                //console.log('CITAS::'+JSON.stringify(this.citas));
                // 1. Genera los cupos en base al horario de la programacion
                // this.cupos = this.generarCupos(this.programacion)

                // 2. Ubicar las citas en los cupos
                // this.ubicarCitasEnCupos(data.data)
            } catch (error) {
                this.$toast('error', 'Erro al consultar las citas del dia seleccionado')
                this.$emit('input', [])
                this.citas = []
            } finally {
                this.loadingItems = false
            }
            
        },

        async cuposOcupados(IdProgramacion){
            try {
                const params = {
                    IdProgramacion: IdProgramacion,
                }
                const { data } = await axios.get('/externa/cupos-ocupados', { params })
                this.ocupados = data.data
            } catch (error) {
                console.log('error::'+error);
                this.$toast('error', 'Error al extraer los cupos ocupados')
            }
        },

        // generarCupos(programacion) {
        //     if (programacion == null || programacion.length == 0) {
        //         return []
        //     }

        //     let fechaInicio = this.$moment(`${programacion.Fecha} ${programacion.HoraInicio}`)
        //     let fechaFin = this.$moment(`${programacion.Fecha} ${programacion.HoraFin}`)
        //     let items = []
        //     let duracion = parseInt(programacion.TiempoPromedioAtencion)

        //     while (fechaInicio.isBefore(fechaFin)) {
        //         items.push({
        //             IdCita: null,
        //             IdProgramacion: programacion.IdProgramacion,
        //             Fecha: fechaInicio.format('YYYY-MM-DD'),
        //             HoraInicio: fechaInicio.format('HH:mm'),
        //             HoraFin: fechaInicio.add(duracion, 'minutes').format('HH:mm'),

        //             IdMedico: programacion.IdMedico,
        //             IdServicio: programacion.IdServicio,
        //             IdEspecialidad: programacion.IdEspecialidad,
        //         })
        //     }
        //     return items
        // },

        // ubicarCitasEnCupos(citas) {
        //     this.cupos = this.cupos.map(item => {
        //         // const cita = citas.find(cita => cita.Fecha==item.Fecha && cita.HoraInicio==item.HoraInicio && cita.HoraFin==item.HoraFin)
        //         const cita = citas.find(cita => cita.Fecha == item.Fecha && cita.HoraInicio == item.HoraInicio)
        //         return cita ?? item
        //     })
        // },

        submited({ action, item }) {
            // this.getCitas(item.IdProgramacion)
            //this.$emit('submited', { action, item })  /* SE COMENTÓ SOCKETS YA DIBUJA LA CITA DADA NO SE NECESITA RECARGAR */
            /*HGJ-PENDIENTE POR OPTIMIZAR*/
            // console.log({ action, item })
            // if (action == 'create') {
            //     this.citas.push(item)
            // } else if (action == 'edit') {
            //     const index = this.citas.findIndex(x => x.IdCita == item.IdCita)
            //     this.citas.splice(index, 1, item)
            // } else if (action == 'delete') {
            //     const index = this.citas.findIndex(x => x.IdCita == item.IdCita)
            //     this.citas.splice(index, 1)
            // }
        },

        clear() {
            this.$emit('input', [])
            // this.cupos = []
            this.citas = []
        },

        getColorCita(item){
            if(item.IdCita) return item.Atendido ?  '#ccefff' : '#9C8DD1'
            else return item?.Ocupado == '1' ? '#FFB74D' : '#B2EDB2'
        }
    }

    // comentario cita cupos
}
</script>

<style>
.cupos-scroll {
    height: calc(100vh - 64px - 96px - 32px);
    overflow-y: auto;
}
</style>
