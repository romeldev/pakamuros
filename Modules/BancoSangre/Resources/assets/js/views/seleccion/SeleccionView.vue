<template>
    <v-card elevation="0">
        <v-card-title>
            <CBasicFilters :form.sync="filters" :resource="apiResource" create
                @clicked="$refs.dataTable.getRecordsByFilter()" @crudClicked="$refs.seleccionformref.openForm($event)"
                icon="img-prueba-de-sangre">
                <template v-slot:title> SELECCIÓN DONANTE </template>
            </CBasicFilters>
        </v-card-title>
        <v-card-text class="py-1">
            <CSimpleDataTable :apiResource="apiResource" :headers="headers" :filters="filters" :donwload.sync="donwload"
                ref="dataTable">
                <template slot="fechaSolicitud" slot-scope="{ item }">
                    <div>{{ item.fechaSolicitud }} {{ item.horaSolicitud }}</div>
                </template>
                <template slot="postulante" slot-scope="{ item }">
                    <div>{{ item.postulante }}</div>
                </template>
                <template slot="estadoexamenfisico" slot-scope="{ item }">
                    <CState :values="item.estadoexamenfisico" xsmall></CState>
                </template>
                <template slot="precalificacion" slot-scope="{ item }">
                    <CState :values="item.precalificacion" xsmall></CState>
                </template>
                <template slot="actions" slot-scope="{ item }">
                    <CEmptyActionsBtn>
                        <template slot="appends">
                            <v-list-item :disabled="!item.show_btns.edit" v-if="barItem('bs.seleccion', 'Modificar')"
                                @click="
                                    $refs.seleccionformref.openForm({
                                        action: 'edit',
                                        item: item,
                                        tab: 1,
                                    })
                                    ">
                                <v-list-item-title :class="item.show_btns.edit ? 'blue--text' : ''">
                                    <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                                    EDITAR</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generateDoc(item.id)">
                                <v-list-item-title class="success--text">
                                    <v-icon color="success" left dark> mdi-file-document </v-icon>
                                    GENERAR DOCUMENTO</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="eliminar(item)">
                                <v-list-item-title class="error--text">
                                    <v-icon color="error" left dark> mdi-trash-can-outline </v-icon>
                                    ELIMINAR</v-list-item-title>
                            </v-list-item>
                        </template>
                    </CEmptyActionsBtn>
                </template>
            </CSimpleDataTable>
        </v-card-text>
        <SeleccionForm ref="seleccionformref" :apiResource="apiResourceForm"
            @submited="$refs.dataTable.getRecordsByFilter()"></SeleccionForm>
    </v-card>
</template>

<script>
export default {
    name: "bancosangre",
    components: {
        SeleccionForm: () => import("@moduleBS/components/seleccion/SeleccionForm.vue"),
        seleccionfilters: () => import("@moduleBS/components/seleccion/SeleccionFilters.vue"),
    },
    data: () => ({
        donwload: false,
        apiResource: "bancosangre/donacion/seleccion",
        apiResourceForm: "bancosangre/donacion",
        headers: [],
        filters: {
            period: "between_dates",
            date_start: Moment().startOf("month").format("YYYY-MM-DD"),
            date_end: Moment().format("YYYY-MM-DD"),
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
            almacen_id: null,
        },
    }),
    mounted() {
        this.connectSocket();
        this.headers = [
            {
                text: "F. Solicitud",
                align: "start",
                sortable: false,
                value: "fechaSolicitud",
            },
            {
                text: "Codigo Post.",
                align: "start",
                sortable: false,
                value: "codigoPostulante",
            },
            {
                text: "Postulante",
                align: "start",
                sortable: false,
                value: "postulante",
            },
            {
                text: "E.Años",
                align: "start",
                sortable: false,
                value: "edad_postulante_anos",
            },
            {
                text: "Tip. Don.",
                align: "start",
                sortable: false,
                value: "tipodonante_text",
            },
            {
                text: "Diferido",
                align: "start",
                sortable: false,
                value: "motivo_diferido",
            },
            {
                text: "Exam. Fisico",
                align: "start",
                sortable: false,
                value: "estadoexamenfisico",
            },
            {
                text: "Precalificación",
                align: "start",
                sortable: false,
                value: "precalificacion",
            },
            {
                text: "",
                align: "start",
                sortable: false,
                value: "actions",
            },
        ];
    },
    beforeDestroy() {
        Echo.leave("bs");
    },
    methods: {
        callAction(action) {
            console.log(action);
        },
        generateDoc(id) {
            window.open(`/${this.apiResource}/print/${id}`, "_blank");
        },
        async eliminar(item) {
            try {
                if (!confirm("¿Está seguro de eliminar este registro?")) return;
                let form = new Form(item);
                let { data } = await form.req('/'+this.apiResource, 'delete');
            } catch (error) {
                this.$toast('error', error);
            }
        },
        connectSocket() {
            Echo.private('bs').listen(".solicituddonacion", (e) => {
                this.displayEvent(e);
            });
        },
        displayEvent({ record, action, mssg }) {
            console.log(record, action, mssg);
            let type = 'info';
            switch (action) {
                case "actualizo":
                    var index = this.$refs.dataTable?.records.findIndex((item) => item.id === record.id);
                    if (index !== -1) {
                        this.$refs.dataTable?.records.splice(index, 1, record);
                    }
                    type = 'warning';
                    break;
                case "elimino":
                    var index = this.$refs.dataTable?.records.findIndex((item) => item.id === record.id);
                    if (index !== -1) {
                        this.$refs.dataTable?.records.splice(index, 1);
                    }
                    type = 'warning';
                    break;
                default:
                    this.$refs.dataTable?.records.unshift(record);
                    break;
            }
            this.$toast(type, mssg)
        },
    },
};
</script>
