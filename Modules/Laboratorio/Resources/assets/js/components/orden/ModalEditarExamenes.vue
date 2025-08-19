<template>
    <!-- <v-row justify="center"> -->
        <v-dialog v-model="showModal" persistent max-width="80vw">
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-file-document-edit</v-icon>EDITAR ORDEN
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text class="pt-3">
                    <v-row dense justify="center">
                        <v-col class="text-center">
                            Exámenes disponibles
                            <v-icon>mdi-arrow-right</v-icon> Exámenes Actuales
                        </v-col>
                    </v-row>
                    <v-row dense>
                        <v-col cols="12" sm="12" md="6">
                            <v-card>
                                <v-card-title>
                                    <!-- <v-spacer></v-spacer> -->
                                    <v-text-field v-model="searchItems" clearable append-icon="mdi-magnify" label="Buscar"
                                        hide-details outlined dense></v-text-field>
                                </v-card-title>
                                <v-data-table :headers="headers" :items="_items" :loading="form.busy"
                                    :search="searchItems" dense disable-sort :footer-props="{
                                        'items-per-page-options': [5, 10, 15],
                                    }" :items-per-page="5">
                                    <template v-slot:item.actions="{ item }">
                                        <v-btn style="width: 24px; height: 24px;" fab dark color="primary" @click="add(item)">
                                            <v-icon small>mdi-plus</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card>
                        </v-col>
                        <v-col cols="12" sm="12" md="6">
                            <v-card>
                                <v-card-title>
                                    <!-- <v-spacer></v-spacer> -->
                                    <v-text-field v-model="searchItemsSelected" clearable append-icon="mdi-magnify" label="Buscar"
                                        outlined dense hide-details></v-text-field>
                                </v-card-title>
                                <v-data-table :headers="headers" :items="form.examenes" :loading="form.busy"
                                    :search="searchItemsSelected" dense disable-sort>
                                    <template v-slot:item.actions="{ item }">
                                        <v-btn style="width: 24px; height: 24px;" fab dark color="error" @click="remove(item)">
                                            <v-icon small>mdi-minus</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="success" :loading="form.busy" @click="save()">ACTUALIZAR</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    <!-- </v-row> -->
</template>

<script>
export default {
    data: () => ({
        showModal: false,
        items: [],
        form: new Form({
            IdOrden: null,
            examenes: [],
        }),
        headers: [
            { text: "Descripción", value: "Descripcion" },
            { text: "Acciones", value: "actions", width: "3rem", align: 'center' },
        ],
        searchItems: "",
        searchItemsSelected: "",
    }),
    computed: {
        _items() {
            return this.items.filter((item) => {
                return !this.form.examenes.some((x) => x.IdExamenPlantilla === item.IdExamenPlantilla);
            });
        },
    },
    methods: {
        async openForm(idOrden) {
            this.form.IdOrden = idOrden;
            await this.findMeta(idOrden);
            this.showModal = true;
        },
        async findMeta(idOrden) {
            try {
                let params = new Object();
                params.IdOrden = idOrden;
                params.service = "getMetaEditarExamenes";
                let { data } = await axios.get(`/lab/common`, { params });
                this.items = data.examenes;
                this.form.examenes = data.currents;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async save() {
            try {
                let { data } = await this.form.put(`/lab/orden/${this.form.IdOrden}`);
                this.close();
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        add(item) {
            this.form.examenes.push(item);
        },
        addAll() {
            this._items.map((item) => {
                this.form.examenes.push(item);
            });
        },
        async remove(item) {
            if (!this.isNull(item.IdEmpleadoValido)) return this.$toast2("warning", "No puedes eliminar un examen validado");
            let { isConfirmed } = await Swal.fire({
                title: "Estas seguro?",
                text: "Si hay datos ingresados en este examen, estos se borraran permanentemente!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, borrar examen!",
                cancelButtonText: "Cancelar",
            });
            if (!isConfirmed) return;
            let index = this.form.examenes.findIndex(
                (x) => x.IdExamenPlantilla === item.IdExamenPlantilla
            );
            this.form.examenes.splice(index, 1);
        },
        removeAll() {
            this.form.examenes = [];
        },
        close() {
            this.form.reset();
            this.form.clear();
            this.searchItems = "";
            this.searchItemsSelected = "";
            this.showModal = false;
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
    },
};
</script>

<style></style>
