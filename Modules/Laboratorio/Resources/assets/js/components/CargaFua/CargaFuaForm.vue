<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="4" sm="4">
                        <v-text-field dense outlined
                            type="search"
                            label="ID"
                            v-model="form.IdExamenPlantilla"
                            hide-details
                            readonly
                           >
                        </v-text-field>
                    </v-col>
                    <v-col cols="8" sm="8">
                        <v-text-field dense outlined
                            type="search"
                            label="Código"
                            v-model="form.codigo"
                            hide-details
                            readonly
                           >
                        </v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-textarea auto-grow dense outlined
                            type="search" rows="2"
                            label="Examen"
                            v-model="form.Descripcion"
                            hide-details
                            readonly
                           >
                        </v-textarea>
                    </v-col>
                    </v-row>
                    <v-divider class="mt-4 mb-4"></v-divider>
                    <v-row dense>
                                <v-col cols="12" sm="6">
                                    <v-autocomplete :loading="loading" :items="meta.pruebaOptions" label="Selecciona Prueba" hide-details="auto"
                                    v-model="form.IdPruebaPlantilla" dense outlined clearable :error="form.errors.has('IdPruebaPlantilla')"
                                    :error-messages="form.errors.get('IdPruebaPlantilla')" >
                                    </v-autocomplete>
                                </v-col>
                                <v-col cols="6" sm="6">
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
                                <v-col cols="6" sm="6">
                                    <v-checkbox dense outlined clearable
                                        :loading="loading"
                                        v-model="form.MuestraResultado"
                                        hide-details="auto" class="custom-checkbox mt-0"
                                        label="Muestra Resultado"
                                        :error="form.errors.has('MuestraResultado')"
                                        :error-messages="form.errors.get('MuestraResultado')" >
                                    </v-checkbox>
                                </v-col>
                                <v-col cols="auto">
                                    <v-checkbox dense outlined clearable
                                        :loading="loading"
                                        v-model="form.Estado"
                                        hide-details="auto"
                                        label="Estado" class="custom-checkbox mt-0"
                                        :error="form.errors.has('Estado')"
                                        :error-messages="form.errors.get('Estado')" >
                                    </v-checkbox>
                                </v-col>
                                <v-col cols="auto">
                                    <v-btn dense small style="width: 28px; height: 28px;" 
                                        fab color="primary" dark
                                        :loading="saving" class="ml-2"
                                        :disabled="loadingForm"
                                        hide-details="auto"
                                        @click="onSubmit('create',null)"
                                        >
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </v-col>
                                <v-col cols="12" class="mt-2 mb-2">
                                    <v-data-table
                                        :headers="headers"
                                        :items="_items"
                                        :loading="loading"
                                        disable-sort dense
                                        disable-filtering
                                        hide-default-footer
                                        class="elevation-2 rounded"
                                        :items-per-page="itemsPerPage"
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
                                                <v-icon :color="item.Estado ? 'success' : 'danger'">mdi-check</v-icon>
                                            </template>
                                        </template>
                                        <template v-slot:[`item.actions`]="{item}" >
                                            <v-btn small dark icon>
                                                <v-icon @click="onSubmit('delete',item)" color="error" small>mdi-delete</v-icon>
                                            </v-btn>
                                        </template>
                                    </v-data-table>
                                </v-col>
                                <v-col cols="12" sm="3" md="3">
                                    <v-select dense outlined
                                        v-model="itemsPerPage"
                                        :items="[10, 25, 50, 100]"
                                        label="Ítems por página"
                                        hide-details="auto"
                                        @change="getData()"
                                    ></v-select>
                                </v-col>
                                <v-col cols="12" sm="9" md="9">
                                    <v-pagination class="mx-auto"
                                        v-model="page"
                                        :length="pageCount"
                                        total-visible="7"
                                        @input="getData(false)"
                                    ></v-pagination>
                                </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>

</template>

<script>
export default {
    data() {
        return {
            icon: "mdi-cogs",
            title: "GESTÓN CARGA FUA",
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
                { text: "ID", value: "IdCargaFua", align: "center" },
                { text: "Examen", value: "ExamenPlantilla.Descripcion" },
                { text: "Prueba", value: "PruebaPlantilla.Descripcion" },
                { text: "Orden", value: "OrdenFua", align: "center" },
                { text: "Muestra Resultado", value: "MuestraResultado", align: "center" },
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
      margin-bottom: 0 !important;
  }
</style>