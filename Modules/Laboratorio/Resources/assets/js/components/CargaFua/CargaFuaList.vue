<template>
    <v-card outline class="ma-2">
        <v-card-title class="d-flex py-2">
                    <v-icon left>{{ icon }}</v-icon
                    >{{ title }}
                    <v-spacer></v-spacer>

        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
                <v-row class="pa-3">

                    <v-col cols="12" md="4" sm="5" >
                        <v-text-field  dense outlined
                            type="search"
                            placeholder="Examen"
                            v-model="form.Descripcion"
                            hide-details
                            @keyup.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="9" md="3" sm="3" >
                        <v-text-field dense outlined
                            type="search"
                            placeholder="Codigo"
                            v-model="form.codigo"
                            hide-details
                            @keyup.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="3" md="2" sm="2" class="text-left">
                        <v-btn class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                </v-row>
            <v-data-table dense
            :headers="headers"
            :items="items"
            :loading="loading"
            disable-sort
            disable-filtering
            hide-default-footer
            :items-per-page="itemsPerPage"
            mobile-breakpoint="0"
            >
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon>
                            <v-icon color="success" @click="clickCrud('show', item)" small>mdi-eye</v-icon>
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
                label="Items por página"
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
</template>
<script>

export default {
    data(){
        return {
            icon: "mdi-cogs",
            title: "Gestión carga FUA",
            loading: false,
            form: new Form({
                IdExamenPlantilla:null,
                Descripcion:null,
                codigo:null,
            }),
            meta:{

            },
            headers:[
                { text: "ID", value: "IdExamenPlantilla" },
                { text: "Código", value: "codigo" },
                { text: "Examen", value: "Descripcion" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],
            loadedMeta:false,
            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
        };
    },
    mounted(){
        this.getData();
    },
    methods:{
        clickCrud(action = "create", item = null) {

            this.$emit("click:crud", { action, item });
        },

        async getData() {
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/laboratorio/listar-examenes-plantillas", {params,});
                this.items = data.data;
                this.totalItems = data.meta.total;
                this.pageCount = data.meta.last_page;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },

        test(item) {
            console.log(item);
        },

        // updateItem({ action, item }) {
        //      this.getData();
        // },
    },

};
</script>
