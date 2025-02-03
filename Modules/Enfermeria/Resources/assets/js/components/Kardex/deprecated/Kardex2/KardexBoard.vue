<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <table width="100%" border="1">
                    <thead>
                        <tr class="text-center">
                            <th colspan="4">
                                MEDICAMENTOS
                                <v-btn icon small title="Buscar medicamentos" @click="clickCrudKardexFechaForm()">
                                    <v-icon small>mdi-magnify</v-icon>
                                </v-btn>
                            </th>
                            <th :colspan="fechas.length">
                                FECHAS
                                <v-btn icon small title="Nueva fecha de registro" @click="clickCrudKardexFechaForm()">
                                    <v-icon small>mdi-plus</v-icon>
                                </v-btn>
                            </th>
                        </tr>
                        <tr class="text-center">
                            <th>DETALLE</th>
                            <th>VIA</th>
                            <th>DOSIS</th>
                            <th>FRECUENCIA</th>

                            <th v-for="(fecha, key) in fechas" :key="key">
                                {{ fecha.Fecha | moment('DD/MM/YYYY') }}
                                <v-btn icon small title="Eliminar fecha" @click="clickCrudKardexFechaForm('delete', fecha, key)">
                                    <v-icon small>mdi-delete</v-icon>
                                </v-btn>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="(detalle, key) in detalles" :key="key">
                            <td>{{ detalle.NombreProducto }}</td>
                            <td>{{ detalle.Via }}</td>
                            <td>{{ detalle.Dosis }}</td>
                            <td>{{ detalle.Frecuencia }}</td>

                            <td v-for="(fecha, keyFecha) in fechas" :key="keyFecha" @contextmenu="openMenuRegistro($event, fecha, detalle)">
                                <KardexRegistroList
                                    :IdKardex="kardex.IdKardex"
                                    :IdKardexFecha="fecha.IdKardexFecha"
                                    :IdKardexDetalle="detalle.IdKardexDetalle"
                                    :Dosis="detalle.Dosis"
                                    :items="registros.filter(x => x.IdKardexFecha == fecha.IdKardexFecha && x.IdKardexDetalle == detalle.IdKardexDetalle)"
                                    @click:crud="$refs.KardexRegistroForm.open($event)"
                                />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </v-card-text>
        </v-card>

        <KardexFechaForm ref="KardexFechaForm" @submited="handleKardexFechaForm" />

        <KardexRegistroForm ref="KardexRegistroForm" @submited="handleKardexRegistroForm" />

        <MenuRegistro ref="MenuRegistro" @click:create="$refs.KardexRegistroForm.open({ action: 'create', item: $event})" />
    </v-dialog>
</template>

<script>
import KardexFechaForm from './KardexFechaForm.vue'


import MenuRegistro from './MenuRegistro.vue'
import KardexRegistroList from './KardexRegistroList.vue'
import KardexRegistroForm from './KardexRegistroForm.vue'

export default {

    components: {
        KardexFechaForm,

        MenuRegistro,
        KardexRegistroList,
        KardexRegistroForm,
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'KARDEX',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/kardex',

            form: new Form({
                IdKardex: null,
                IdAtencion: null,
                IdEmpleado: null,
                SecuenciaEstancia: null,
                Fecha: null,
            }),

            fechas: [],
            detalles: [],
            registros: [],

            kardex: {},

        }
    },

    mounted() {
        this.open({
            "IdKardex": 7,
            "IdAtencion": 460407,
            "IdEmpleado": 4792,
            "IdServicio": 118,
            "SecuenciaEstancia": 2,
            "Fecha": "2023-04-26T16:05:00.000000Z",
            "Servicio": "EM. TÓPICO MEDICINA I HGJ",
            "Empleado": "Diaz Ramos Romel"
        })
        // this.initFakeDetalles()
    },

    methods: {

        openMenuRegistro(e, fecha, detalle) {
            e.preventDefault()
            // this.$refs.MenuRegistro.open(e, fecha, detalle)

            const data = {
                x: e.clientX,
                y: e.clientY,
                IdKardex: this.kardex.IdKardex,
                IdKardexFecha: fecha.IdKardexFecha,
                IdKardexDetalle: detalle.IdKardexDetalle,
                Dosis: detalle.Dosis,
            }

            this.$refs.MenuRegistro.open(data)
        },

        handleKardexRegistroForm({action, item}) {
            if(action=='create'){
                this.registros.push(item)
            }
            if(action=='delete'){
                const index = this.registros.findIndex(x => x.IdKardexRegistro == item.IdKardexRegistro )
                this.registros.splice(index, 1)
            }
        },

        clickCrudKardexFechaForm(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    IdKardex: this.kardex.IdKardex,
                    IdEmpleado: this.$store.getters['GET_USER_ID'],
                    Fecha: null,
                }
            }
            this.$refs.KardexFechaForm.open({action, item, index})
        },

        handleKardexFechaForm({action, item}) {
            // console.log('handleKardexFechaForm', action, item)
            if(action=='create'){
                this.fechas.push(item)
            }
            if(action=='delete'){
                const index = this.fechas.findIndex(x => x.IdKardexFecha == item.IdKardexFecha )
                this.fechas.splice(index, 1)
            }
        },

        initFakeDetalles() {
            this.detalles = [
                {
                    NombreProducto: 'Amoxicilina 500mg',
                    Via: 'Oral',
                    Dosis: '1',
                    Frecuencia: 'cada 12 horas',
                },
                {
                    NombreProducto: 'Paracetamol 500mg',
                    Via: 'Oral',
                    Dosis: '2',
                    Frecuencia: 'cada 8 horas',
                },
            ]
        },

        async open(kardex){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.kardex = JSON.parse(JSON.stringify(kardex))

            this.getKardexInfo(kardex.IdKardex)
        },

        async getKardexInfo(IdKardex) {
            try {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${IdKardex}`)
                this.fechas = data.data.Fechas
                this.detalles = data.data.Detalles
                this.registros = data.data.Registros
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar la informacion del Kardex')
            } finally {
                this.loading = false
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.kardex = {}
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdKardex}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Kardex Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Kardex Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Kardex Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }

                this.$emit('submited', { item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
