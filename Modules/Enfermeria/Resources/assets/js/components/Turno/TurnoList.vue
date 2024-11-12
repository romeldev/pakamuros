<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <v-btn color="primary" small rounded @click="clickCrud()">
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="pa-3">
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="Código"
                        placeholder="Código"
                        v-model="form.Codigo"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined
                        type="search"
                        label="Descripción"
                        placeholder="Descripción"
                        v-model="form.Descripcion"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
            </v-row>
            <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact">

                <template v-slot:[`item.Color`]="{ item }">
                    <!--v-avatar :color="item.Color" size="25"></v-avatar-->
                    <div :style="{ backgroundColor: item.Color, width: '60px', height: '15px' }" >
                    </div>
                </template>


                <template v-slot:[`item.actions`]="{ item }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>

            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)"></v-pagination>
        </v-card-actions>
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-timer",
            title: "Turnos Enfermería",
            loading: false,
            form: new Form({
                Codigo: null,
                Descripcion: null,
                IdUPS: null,
                idServicio: null,    
            }),


            headers: [
                { text: "Código", value: "Codigo" },
                { text: "Descripción", value: "Descripcion" },
                { text: "Hora Inicio", value: "Inicio" },
                { text: "Hora Fin", value: "Fin" },
                { text: "Color", value: "Color" },
                { text: "Operaciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
        };
    },
    mounted() {
        this.getData();
    },
    methods: {
        clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true;
                this.form.clear();
                const params = {
                ...this.form.data(),
                page: this.page,
                itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/enfermeria/turno", {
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

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.Id==item.Id)
                this.items.splice(index, 1, item)                                
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.Id==item.Id)
                this.items.splice(index, 1)
            }else{
                this.getData()
            }
        },
    
    },
}

</script>
<style scoped>
</style>