<template>
     <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}

                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">   
                <v-row>
                    <v-col cols="12" md="12">
                        <v-text-field dense outlined type="text" :label="'Nombre'" v-model="form.Nombre"
                            hide-details="auto" :error="form.errors.has('Nombre')"
                            :error-messages="form.errors.get('Nombre')"
                            @change="getData()"></v-text-field>
                    </v-col>
                </v-row>           

                <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0">
                <template v-slot:[`item.actions`]="{ item }">

                    <v-btn icon small @click="clickCrud('select', item)">
                            <v-icon samll>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    <!-- <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>                        
                         <v-list dense>
                            <v-list-item @click="clickCrud('select', item)">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>                            
                        </v-list> 
                    </v-menu> -->
                </template>

            </v-data-table>
            </v-card-text>
            <v-card-actions>
                <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
                </div>
                <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                    @input="getData()"></v-pagination>           
            </v-card-actions>
        </v-card>



    </v-dialog> 
</template>

<script>

export default {

    data() {
        return {
            icon: "mdi-medical-bag",
            title: "Buscador - Productos",
            dialog: false,            
            loading: false,
            loadingForm: false,
            form: new Form({
                IdProducto: null,
                Nombre: null,
                Codigo: null,
            }),
            action: null,

            headers: [               
                { text: "Codigo", value: "Codigo" },
                { text: "Nombre", value: "Nombre" },
                { text: "Seleccionar", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            filtros: [
                { text: "Codigo", value: "Codigo" },
                { text: "Nombre", value: "Nombre" },                
            ],
          
        };
    },

    // mounted() {
    //     this.getData();
    // },

    methods: {
        clickCrud(action = 'select', item = null) {
            console.log('selecionado');
            this.$emit('click:crud', { 
                action, 
                item 
            })
        },

        async open({ action = "create", item = null }) {
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = action;           
            if (action != 'create') {
                try {
                    this.loading = true;                 
                    this.getData();           
                } catch (error) {
                    this.toast('error', 'No se pudo recuperar la informacion de turnos.')
                } finally {
                    this.loading = false
                }
            }
        },
     
        close() {
            this.form.clear();
            this.form.reset();
            this.action = null;
            this.item = null;
            this.dialog = false;

        },

        async onSubmit() {
            try {
                this.saving = true;
                this.form.clear();

                const method =
                    this.action == "edit"
                        ? "PUT"
                        : this.action == "delete"
                            ? "DELETE"
                            : "POST";
                const url =
                    method == "POST"
                        ? `/common/servicio`
                        : `/common/servicio/${this.form.IdEspecialidad}`;
                        
                const { data } = await this.form.submit(method, url);

                // return

                if (this.action == "create") {
                    this.$toast("success", "Servicio Registrado!");
                    this.$emit("submited", {
                        action: this.action,
                        item: data.data,
                        index: this.index,
                    });
                } 
                this.closeForm();
            } catch (error) {
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
            } finally {
                this.saving = false;
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false

        },  
        
        async getData(resetPage = true) {
            //if (resetPage) this.page = 1;
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/common/catalogoServicio", {
                    params,
                });
                this.items = data.data;
                this.totalItems = data.meta.total;
                this.pageCount = data.meta.last_page;

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },

    },
};
</script>
  
<style></style>