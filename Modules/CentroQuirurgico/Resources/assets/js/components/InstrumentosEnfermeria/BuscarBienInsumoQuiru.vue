<template>
    <div class="text-center">
        <v-menu
            v-model="menu"
            :close-on-content-click="false"
            :close-on-press-espace="true"
          
            offset-y

        >
            <template v-slot:activator="{ on, attrs }">
                <v-btn
                    color="info"
                    dark
                    v-bind="attrs"
                    v-on="on"
                    rounded
                    small
                    icon
                >
                    <v-icon>mdi-magnify</v-icon>
                  
                </v-btn>
            </template>

            <v-card>
                <v-card-title>
                    <v-text-field dense solo
                        class="select-prepend"
                        type="search"
                        autofocus
                        ref="search"
                        placeholder="Buscar"
                        v-model="form.search"
                        @keydown.stop="onKeyDown"
                        @keyup.enter="getData()"
                        hide-details="auto"
                        :error="form.errors.has('search')"
                        :error-messages="form.errors.get('search')"
                    ></v-text-field>
                </v-card-title>

                <v-card-text class="pa-0">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        item-key="IdDiagnostico"
                        @click:row="onSelect"

                        disable-sort
                        disable-filter
                        disable-pagination
                        hide-default-footer
                        mobile-breakpoint="0"

                        fixed-header
                        height="300px"
                    >
                        <template v-slot:[`item.SaldoCantidad`]="{ item }" >
                            {{ item.SaldoCantidad | decimal(0) }}
                        </template>
                        <template v-slot:[`item.SaldoFarm`]="{ item }" >
                            {{ item.SaldoFarm | decimal(0) }}
                        </template>
                        <template v-slot:[`item.StockGeneral`]="{ item }" >
                            {{ item.StockGeneral | decimal(0) }}
                        </template>
                        <template v-slot:[`item.Precio`]="{ item }" >
                            {{ item.Precio | decimal(2) }}
                        </template>
                        
                        
                    </v-data-table>
                </v-card-text>
                <v-card-actions>
                    <v-pagination class="mx-auto"
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-card-actions>
            </v-card>
        </v-menu>
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

export default {

    props: {
       // width: { type: Number, default: 500 },
        closeAfterSelect: { type: Boolean, default: false },

    },
    props: {
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },


    data() {
        return {
            menu: false,
           // apiResource: '/cqx/search/insumos',
            apiResource: '/cqx/search/recetas',

            form: new Form({
                search: null,
                IdAtencion: null
            }),

            loading: false,

            items: [],

            allowEscKey: true,

            canFetch: false,

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            headers: [
            
            { text: "IdReceta", value: "IdReceta" }, 
        //    { text: "Descripción", value: "Detalles[0].Nombre" }, 
            ],
        }
    },

    watch: {
        menu(value) {
            this.clearData()
        },

        'form.search'() {
            this.allowEscKey = true; // establece la variable de estado en true cuando se escribe texto
        },
        
    },
    mounted() {
    console.log("Datos de la atenciónnnnn:", this.atencion);
},
    
    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,
            //  programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,

            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,
            evoluciones: (state) => state.cqx.atencion.evoluciones,

            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }

        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },

        ...mapGetters({
            evolucionActual: 'cqx/atencion/GET_EVOLUCION_ACTUAL',
        }),

        signosVitales() {
         //   console.log("🔁 Usando evolución actual:", this.evolucionActual);
            return this.evolucionActual?.SignoVital || null;
        },


        serviciosHos() {
            return this.servicios.filter(x => x.IdTipoServicio == 3)
        },
        _estancias() {
            if (this.emerHosp) {
                this.estanciasX = this.estanciasX || []; // Si es undefined, lo inicializa como un array vacío
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia);
            }
            return (this.estanciasX || []).filter(estancia => estancia.TieneSignos > 0);
        },

    },


    methods: {

        onSelect(item) {
            this.$emit('select', item)

            if (this.closeAfterSelect) {
                this.menu = false
            }
        },

        changeFilter() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        onKeyDown(event) {
            this.canFetch = true

            if (event.keyCode === 27 && this.allowEscKey) { // 27 es el código de la tecla "Esc"
                event.preventDefault(); // evita que se cierre el campo de texto
                this.allowEscKey = false; // establece la variable de estado en false
                this.form.search = ''
            }
        },

        clearData() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.page = 1
            this.pageCount = 0
            this.canFetch = false
        },

        // async getData(resetPage=true) {
        //     if(this.canFetch==false) return this.canFetch=true

        //     if(resetPage) this.page = 1

        //     try {
        //         this.loading = true
        //         this.form.clear()
        //         const params = {
        //             ...this.form.data(),
        //             page: this.page,
        //         }

        //         const {data} = await this.form.get(`${this.apiResource}`, {params})
        //         this.items = data.data
        //         this.pageCount = data.meta.last_page
        //     } catch (error) {
        //         this.$toast('error', error.message)
        //     } finally {
        //         this.loading = false
        //     }
        // },
        async getData(resetPage = true) {
    if (this.canFetch === false) return this.canFetch = true;

    if (resetPage) this.page = 1;

    try {
        this.loading = true;

        // Asegúrate de que el IdAtencion esté disponible
        const IdAtencion = this.atencion?.IdAtencion;  // Obtiene el IdAtencion de la atención

        // Verifica si el IdAtencion está definido
        if (!IdAtencion) {
            console.error("IdAtencion no encontrado");
            return;
        }

        // Configura los parámetros de la solicitud
        const params = {
            ...this.form.data(),  // Agrega cualquier otro dato del formulario
            IdAtencion: IdAtencion,  // Asegúrate de que el IdAtencion se pase correctamente
            page: this.page,  // Añade la página actual para la paginación
        };

        console.log("Parametros enviados: ", params);  // Revisa en consola los parámetros que se están enviando

        // Realiza la solicitud con los parámetros
        const { data } = await this.form.get(`${this.apiResource}`, { params });

        // Asigna los datos obtenidos
        this.items = data.data;
        this.pageCount = data.meta.last_page;

    } catch (error) {
        console.error("Error al obtener los datos de las recetas:", error.message);
        this.$toast('error', error.message);
    } finally {
        this.loading = false;
    }
}


    }
}
</script>

<style scoped>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }


    .table-detail {
        padding: 0px !important;
    }

</style>
