<template>
    <v-card>
        <v-card-title>
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}
                    <v-btn small icon color="primary" class="ml-1"
                        @click="clickCrud()"
                        v-if="registraPreAdmision"
                    >
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>


                    <v-spacer></v-spacer>
                    <v-btn color="#107D42" small dark
                        :to="{name: 'emer.reportes.ingresos'}"
                    >
                        <v-icon>mdi-microsoft-excel</v-icon>Exportar
                    </v-btn>
                </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text>

                    <v-row dense>
                        <!-- IdServicioTriaje -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense outlined clearable
                                :items="serviciosTriaje"
                                label="Triaje"
                                v-model="form.IdServicioTriaje"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioTriaje')"
                                :error-messages="form.errors.get('IdServicioTriaje')"
                                @change="getData()"
                            ></v-select>
                        </v-col>
                        <!-- Fecha -->
                        <v-col cols="6" sm="6" md="4">
                            <v-text-field dense clearable outlined
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('Fecha')"
                                :error-messages="form.errors.get('Fecha')"
                                @change="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- IdTriaje -->
                        <v-col cols="6" sm="6" md="4">
                            <v-text-field dense outlined clearable
                                type="search"
                                label="Código Triaje"
                                v-model="form.IdTriaje"
                                hide-details="auto"
                                :error="form.errors.has('IdTriaje')"
                                :error-messages="form.errors.get('IdTriaje')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- IdIngreso -->
                        <!-- <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                type="search"
                                label="ID Ingreso"
                                v-model="form.IdIngreso"
                                hide-details="auto"
                                :error="form.errors.has('IdIngreso')"
                                :error-messages="form.errors.get('IdIngreso')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col> -->
                        <!-- ApellidosNombres -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined clearable
                                type="search"
                                label="Paciente"
                                v-model="form.ApellidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('ApellidosNombres')"
                                :error-messages="form.errors.get('ApellidosNombres')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="10" sm="6" md="4">
                            <v-text-field dense outlined clearable
                                type="search"
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="2" sm="2" md="2" class="text-left">
                            <v-btn class="primary" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                        </v-col>

                        <v-col cols="12" class="mt-2 mb-2">
                            <v-data-table dense
                                :headers="headers"
                                :items="items"
                                disable-sort
                                disable-filtering
                                disable-pagination
                                hide-default-footer
                                :loading="loading"
                                class="elevation-2 rounded"
                            >
                                <template v-slot:[`item.IdTriaje`]="{ item }" >
                                    <v-chip small outlined label color="info" title="copiar" @click="copyTriaje(item)">{{ item.IdTriaje }}</v-chip>
                                </template>
                                <template v-slot:[`item.IdCuenta`]="{ item }" >
                                    <span>{{ item.IdCuenta }}</span>
                                </template>
                                <template v-slot:[`item.ServicioActual`]="{ item }" >
                                    <span v-if="item.ServicioActual">{{ item.ServicioActual }}</span>
                                    <span v-else class="grey--text">{{ item.TriajeServicio }}</span>
                                </template>

                                <template v-slot:[`item.FechaRegistro`]="{ item }" >
                                    {{ item.FechaRegistro | moment('DD/MM/YYYY H:mm')}}
                                </template>
                                <template v-slot:[`item.ServicioTriaje`]="{item}">
                                    {{ item.ServicioTriaje | capitalize }}
                                    <v-chip x-small outlined label color="info" class="ml-2" v-if="item.IdTriaje">{{ item.IdTriaje }}</v-chip>
                                </template>

                                <template v-slot:[`item.Paciente`]="{item}">
                                    {{ `${item.NroDocumento} - ${item.ApellidosNombres}` }}
                                </template>

                                <template v-slot:[`item.TriajeServicio`]="{ item }" >
                                    <span v-if="item.TriajeTipoAtencion==3"
                                        v-html="capitalize(item.TriajeTipoAtencionText)"
                                    ></span>
                                    <span v-else
                                        v-html="capitalize(item.TriajeServicio)"
                                    ></span>
                                </template>
                                <template v-slot:[`item.ApellidosNombres`]="{item}">
                                    {{ item.ApellidosNombres | capitalize}}
                                </template>

                                <template v-slot:[`item.Servicio`]="{ item }" >
                                    <span v-if="item.TipoAtencion==2">
                                        {{ item.Servicio }}
                                    </span>
                                </template>

                                <template v-slot:[`item.Recibido`]="{ item }" >

                                    <div v-if="item.IdEstanciaActual">
                                        <v-icon color="green" v-if="item.Recibido" small title="Confirmado">mdi-check-bold</v-icon>
                                        <v-icon color="error" v-else title="Pendiente" small>mdi-clock-outline</v-icon>

                                        <v-btn
                                            x-small
                                            rounded
                                            outlined
                                            :color="item.Recibido===true? 'info' : 'grey'"
                                            v-if="sePuedeAtender(item)"
                                            @click="goAtencion(item)"
                                        >Atender</v-btn>
                                    </div>
                                </template>

                                <template v-slot:[`item.actions`]="{ item, index }" >

                                    <v-btn x-small class="mb-1"
                                        @click="clickCrudSignosVitales(item, index )"
                                        rounded outlined
                                        :color="item.IdSigno? 'pink': 'grey'"
                                        block
                                    >
                                        <v-icon small left>mdi-heart-pulse</v-icon>
                                        Signos. V
                                    </v-btn>

                                    <v-btn x-small
                                        @click="clickCrudTriaje(item, index )"
                                        rounded outlined
                                        :color="item.IdTriaje? 'primary': 'grey'"
                                        block
                                    >
                                        <v-icon small left>mdi-stethoscope</v-icon>
                                        Triaje
                                    </v-btn>

                                    <v-menu offset-y>
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon small
                                                v-bind="attrs"
                                                v-on="on"
                                            >
                                                <v-icon small>mdi-cog</v-icon>
                                            </v-btn>
                                        </template>
                                        <v-list dense>
                                            <v-list-item @click="clickCrud('edit', item, index )"  v-if="registraPreAdmision">
                                                <v-list-item-title class="success--text">
                                                    <v-icon small class="success--text" left>mdi-file</v-icon>
                                                    Ingreso
                                                </v-list-item-title>
                                            </v-list-item>
                                            <v-list-item @click="clickCrud('delete', item, index )"
                                                v-if="registraPreAdmision && item.IdAtencion==null"
                                                :disabled="item.IdUsuario!==$user().IdEmpleado"
                                            >
                                            <v-list-item-title class="error--text">
                                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                                    Eliminar
                                                </v-list-item-title>
                                            </v-list-item>
                                        </v-list>
                                    </v-menu>

                                </template>
                            </v-data-table>
                        </v-col>
                        <v-col cols="12" sm="2" md="2">
                            <v-select
                                dense
                                outlined
                                v-model="itemsPerPage"
                                :items="[10, 25, 50, 100]"
                                label="Ítems por página"
                                hide-details="auto"
                                @change="getData()"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="10" md="10">
                            <v-pagination
                                v-model="page"
                                :length="pageCount"
                                total-visible="7"
                                @input="getData(false)"
                            ></v-pagination>
                        </v-col>
                    </v-row>

        </v-card-text>
<!--
        <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->
        <AlertPrint ref="AlertPrint" />
        <RecibirPaciente ref="RecibirPaciente" @submited="handleRecibirPaciente" />
    </v-card>
</template>

<script>

import { mapGetters, mapState } from 'vuex'
import RecibirPaciente from './../Atencion/RecibirPaciente.vue'

export default {
    components: {
        RecibirPaciente,
    },

    props: {
        IdTipoServicio: {
            type: Number,
            require: true
        },
    },

    data() {
        return {
            icon: 'mdi-stethoscope',

            title: 'INGRESOS',

            loading: false,

            form: new Form({
                IdIngreso: null,
                IdTriaje: null,
                NroDocumento: null,
                ApellidosNombres: null,
                IdServicioTriaje: null,
                // Fecha: '2024-07-08',
                Fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'ID', value: 'IdIngreso' },
                { text: 'Fecha', value: 'FechaRegistro' },
                { text: 'Triaje', value: 'ServicioTriaje' },
                { text: 'Paciente', value: 'Paciente' },
                // { text: 'Servicio Atención', value: 'TriajeServicio' },
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'Consultorio Actual', value: 'ServicioActual' },
                { text: 'Recibido', value: 'Recibido', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            meta: {},

            items: [],
            itemsPerPage: 25,
            pageCount: 0,
            page: 1,
        }
    },

    watch: {
        'form.IdServicioTriaje': (val) => {
            localStorage.setItem('IdServicioTriaje', val)
        },
    },

    created() {
        if(localStorage.getItem('IdServicioTriaje')) {
            this.form.IdServicioTriaje = parseInt(localStorage.getItem('IdServicioTriaje'))
        }
    },

    mounted() {
        this.getData()
        this.startSocket()
    },

    beforeDestroy() {
        this.finishSocket()
    },

    computed: {
        ...mapGetters({
            barItems: 'GET_ITEMS'
        }),

        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
        }),

        serviciosTriaje() {
            return this.servicios.filter(x => x.EsTriaje==true)
        },

        registraPreAdmision() {
            // return true
            return this.barItems.find(x => x.ClaveItem=='Ingreso') !== undefined
        },

        tomaSignosVitales() {
            // return true
            return this.barItems.find(x => x.ClaveItem=='SignosVitalesE') !== undefined
        },

        realizaTriaje() {
            // return true
            return this.barItems.find(x => x.ClaveItem=='TriajeE') !== undefined
        },
    },

    methods: {
        sePuedeAtender(item) {
            return item.IdCuenta!==null && item.IdServicioActual===item.IdServicioTriaje
        },

        goAtencion(item) {
            if(item.Recibido) {
                this.$router.push({name: 'emer.atencion.filiacion', params: {id: item.IdAtencion} })
                return
            }
            this.$refs.RecibirPaciente.open(item)
        },

        handleRecibirPaciente(data) {
            // console.log('handleRecibirPaciente', data)
            let atencion = this.items.find(x => x.IdAtencion == data.IdAtencion)
            if(atencion) {
                atencion.Recibido = true
                atencion.IdMedicoRecibe  = data.IdMedicoRecibe
                atencion.MedicoRecibe = data.MedicoRecibe
            }
        },

        capitalize(content) {
            if (!content) return '';
            return this.$options.filters.capitalize(content);
        },

        copyTriaje(data) {
            const textToCopy = data.IdTriaje;
            const textarea = document.createElement('textarea');
            textarea.value = textToCopy;
            document.body.appendChild(textarea);

            // Selecciona el texto en el área de texto recién creado
            textarea.select();
            textarea.setSelectionRange(0, textarea.value.length);

            // Intenta copiar el texto al portapapeles
            try {
                document.execCommand('copy');
                this.$toast('info', `Texto copiado al portapapeles: ${textToCopy}`);
            } catch (err) {
                this.$toast('error', 'Error al copiar al portapapeles:', err);
            }

            // Elimina el área de texto temporal del DOM
            document.body.removeChild(textarea);
        },

        startSocket() {
            Echo.private('auth').listen('.emergencia-nueva-admision', (e) => {
                const data = e.payload
                this.$play();
                this.$toast('info', data.Mensaje, {
                    timeout: 5000,
                })

                let ingreso = this.items.find(x => x.IdTriaje == data.IdTriaje)
                if(ingreso){
                    ingreso.IdAtencion = data.IdAtencion
                    ingreso.IdCuenta = data.IdCuenta

                    ingreso.IdEstanciaActual = data.IdEstanciaActual
                    ingreso.IdServicioActual = data.IdServicioActual
                    ingreso.Recibido = data.Recibido
                    ingreso.ServicioActual = data.ServicioActual
                    ingreso.IdMedicoRecibe = data.IdMedicoRecibe
                    ingreso.MedicoRecibe = data.MedicoRecibe
                }
            })
        },

        finishSocket() {
            Echo.leave("auth");
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        clickCrudSignosVitales(ingreso, index=null) {
            if(ingreso.IdSigno==null){
                this.$emit('click:crud-sv', {action: 'create', item: {IdIngreso: ingreso.IdIngreso}, index, ingreso})
            }else {
                this.$emit('click:crud-sv', {action: 'edit', item: {IdSigno: ingreso.IdSigno}, index, ingreso})
            }
        },

        clickCrudTriaje(ingreso, index=null) {
            if(ingreso.IdTriaje){
                this.$emit('click:crud-triaje', {action: 'edit', item: null, index, ingreso})
            }else{
                this.$emit('click:crud-triaje', {action: 'create', item: null, index, ingreso})
            }
        },


        goReport() {
            const url = '/emergencia/triajes/reporte/general'
            window.open(url, '_blank');
        },


        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get('/emergencia/ingresos', {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            // console.log({action, item, index})
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdIngreso==item.IdIngreso)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                // const index = this.items.findIndex(x => x.Id==item.Id)
                // this.items.splice(index, 1)
                // this.getData()
                this.getData()
            }else{
                // this.items.push(item)
                // this.getData()
                this.getData()
            }
        },

        updateItemSV(data) {
            const signo = data.item
            let ingreso = this.items.find(x => x.IdIngreso == signo.IdIngreso)
            ingreso.IdSigno = signo.IdSigno
        },

        updateItemTriaje(data) {
            const triaje = data.item
            let ingreso = this.items.find(x => x.IdIngreso == triaje.IdIngreso)
            ingreso.IdTriaje = triaje.IdTriaje
        },

        generateTicket(item) {
            const url = `/emergencia/triajes/${item.IdIngreso}/ticket`
            window.open(url,'_blank');
        },

        generateFicha(item, format="pdf") {
            const url = `/emergencia/triajes/${item.IdIngreso}/ficha?format=${format}`
            window.open(url,'_blank');
        }
    }
}
</script>

