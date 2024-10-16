<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="4" sm="4" md="4">
                        <v-text-field dense outlined
                            type="search"
                            label="ID"
                            v-model="form.IdExamenPlantilla"
                            hide-details
                            readonly
                           >
                        </v-text-field>
                    </v-col>
                    <v-col cols="8" sm="8" md="8">
                        <v-text-field dense outlined
                            type="search"
                            label="Codigo"
                            v-model="form.codigo"
                            hide-details
                            readonly
                           >
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field  dense outlined
                            type="search"
                            label="Examen"
                            v-model="form.Descripcion"
                            hide-details
                            readonly
                           >
                        </v-text-field>
                    </v-col>
                </v-row>
                <v-divider></v-divider>
                <v-row>
                    <v-col cols="8" sm="8" md="8">
                        <v-autocomplete :loading="loading" :items="meta.pruebaOptions" label="Selecciona Prueba" hide-details="auto"
                        v-model="form.IdPruebaPlantilla" dense outlined clearable :error="form.errors.has('IdPruebaPlantilla')"
                        :error-messages="form.errors.get('IdPruebaPlantilla')" >
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="4" sm="4" md="4">
                        <v-text-field
                            dense outlined clearable
                            :loading="loading"
                            type="number"
                            v-model="form.OrdenFua"
                            label="Orden Fua"
                            hide-details="auto"
                            min="0"
                            :error="form.errors.has('OrdenFua')"
                            :error-messages="form.errors.get('OrdenFua')"
                        >
                        </v-text-field>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-checkbox dense outlined clearable
                            :loading="loading" class="custom-checkbox"
                            v-model="form.MuestraResultado"
                            hide-details="auto"
                            label="Muestra Resultado"
                            :error="form.errors.has('MuestraResultado')"
                            :error-messages="form.errors.get('MuestraResultado')" >
                        </v-checkbox>
                    </v-col>
                    <v-col cols="3" sm="3" md="3">
                        <v-checkbox dense outlined clearable
                            :loading="loading" class="custom-checkbox"
                            v-model="form.Estado"
                            hide-details="auto"
                            label="Estado"
                            :error="form.errors.has('Estado')"
                            :error-messages="form.errors.get('Estado')" >
                        </v-checkbox>
                    </v-col>
                    <v-col cols="3" sm="3" md="3" class="d-flex align-center justify-center">
                        <v-btn dense small
                            rounded
                            :loading="saving"
                            :disabled="loadingForm"
                            hide-details="auto"
                            color="primary"
                            @click="onSubmit('create',null)"
                            ><v-icon small>mdi-plus</v-icon>Agregar
                        </v-btn>
                    </v-col>
                </v-row>
                <v-divider></v-divider>
                <v-data-table
                    :headers="headers"
                    :items="_items"
                    :loading="loading"
                    disable-sort
                    disable-filtering
                    hide-default-footer
                    :items-per-page="itemsPerPage"
                    mobile-breakpoint="0"
                >

                    <template v-slot:[`item.MuestraResultado`]="{item}" >
                        <template >
                            <v-icon :color="item.MuestraResultado ? 'success' : 'red'">
                                {{ item.MuestraResultado ? 'mdi-check' : 'mdi-cancel' }}
                            </v-icon>
                        </template>
                    </template>

                    <template v-slot:[`item.Estado`]="{item}" >
                        <template v-if="item.Estado">
                            <v-icon :color="item.Estado ? 'success' : 'danger'" small>mdi-check</v-icon>
                        </template>
                    </template>
                    <template v-slot:[`item.actions`]="{item}" >
                        <v-btn small icon>
                            <v-icon @click="onSubmit('delete',item)" color="error" small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
            <v-card-actions>
            <div style="width: 180px">
                <v-select
                dense
                outlined
                v-model="itemsPerPage"
                :items="[10, 25, 50, 100]"
                label="Registros por pagina"
                hide-details="auto"
                @change="getData()"
                ></v-select>
            </div>
            <v-pagination
                class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="10"
                @input="getData()"
            ></v-pagination>
        </v-card-actions>
        </v-card>
    </v-dialog>

</template>

<script>
export default {
    data() {
        return {
            icon: "mdi-cogs",
            title: "Carga FUA",
            dialog: false,
            saving: false,
            loading: false,
            loadingForm: false,
            action:null,
            form: new Form({
                IdCargaFua:null,
                IdExamenPlantilla:null,
                IdPrueba:null,
                IdPruebaPlantilla:null,
                OrdenFua:null,
                MuestraResultado:null,
                Estado:null,

                codigo:null,
                Descripcion:null,
            }),
            meta:{
                pruebaOptions:[],
            },
            headers:[
                { text: "ID", value: "IdCargaFua", align: "center"},
                { text: "Examen", value: "ExamenPlantilla.Descripcion" },
                { text: "Prueba", value: "PruebaPlantilla.Descripcion" },
                { text: "Orden", value: "OrdenFua", align: "center" },
                { text: "Muestra Resultado", value: "MuestraResultado" },
                { text: "Estado", value: "Estado", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],
            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            apiCommon: "/laboratorio/common",
        };
    },
    mounted(){
       // this.getData();
    },
    computed:{
        _items(){
            return this.items.filter(x=> x.IdExamenPlantilla==this.form.IdExamenPlantilla);
        }
    },
    methods: {
        async open({ action = "create", item = null }){
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = action;
            if (!this.loadedMeta) this.getMeta();
            if (action != "create") {
                this.form.fill(item);
                this.form.Estado=false;
            }
            this.getData();
        },
        close() {
            this.form.clear();
            this.form.reset();
            this.action = null;
            this.item = null;
            this.dialog = false;
        },
        async getMeta() {
        try {
            this.loadingMeta = true;
                const params = { service: "getMetaSelectCargaFuaForm" };
                const { data } = await this.form.get(this.apiCommon, {
                params,
                });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },
        async getData() {
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/laboratorio/carga-fuas", {params,});
                this.items = data.data;
                this.totalItems = data.meta.total;
                this.pageCount = data.meta.last_page;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },

        async onSubmit(action, item) {
            try{
                if(item!=null){
                    this.form.IdCargaFua=item.IdCargaFua;
                }  else{
                    this.form.IdCargaFua=null;
                }

                if(!this.form.MuestraResultado){
                    this.form.MuestraResultado=null;
                }

                this.saving = true;
                this.form.clear();
                const method =  action=="delete" ? "DELETE" : "POST" ;
                const url = method=="POST" ?`/laboratorio/cargafuas`: `/laboratorio/cargafuas/${this.form.IdCargaFua}`;
                const { data } = await this.form.submit(method, url);

                if(action=="create"){
                    this.$toast("info", "Registro agregado correctamente...!");
                    this.getData();
                }else{
                    this.$toast("info", "Eliminado correctamente...!");
                    const index = this.items.findIndex(x => x.IdCargaFua == item.IdCargaFua)
                    this.items.splice(index, 1)
                }

                //this.closeForm();

            }catch(error){
                this.$toast("error", error.message);
            }finally{
                this.saving = false;
            }

        },

        removeItem(item) {
            // const index = this.items.findIndex(x => x.Codigo == item.Codigo)
            // this.items.splice(index, 1)
        },



    },
};
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>
