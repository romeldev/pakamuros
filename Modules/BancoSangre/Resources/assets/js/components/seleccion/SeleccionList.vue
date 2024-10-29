<template>
    <v-card>
        <v-card-subtitle>
            <CDataFilter v-model="form.see_more" :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable :crud="$can('bs.seleccion', 'A')" @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="6" md="3">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" clearable label="N° Archivo">
                        </PacienteField>
                    </v-col>
                    <v-col cols="6" md="3">
                        <v-text-field label="N° Documento Postulante" v-model="form.nroDocumento" hide-details dense outlined
                            clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="5" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="5" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <!-- <v-col cols="3" md="2">
                        <v-btn class="primary right" @click="getData()">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col> -->
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">

                <template slot="fechaSolicitud" slot-scope="{ item }">
                    {{ $moment(item.fechaSolicitud).format('DD/MM/YYYY HH:mm') }}
                </template>

                <template slot="postulante" slot-scope="{ item }">
                    {{ item.postulante | capitalize }}
                </template>

                <template slot="tipodonante_text" slot-scope="{ item }">
                    {{ item.tipodonante_text | capitalize }}
                </template>

                <template slot="motivo_diferido" slot-scope="{ item }">
                    {{ item.motivo_diferido | capitalize }}
                </template>

                <template #estadoexamenfisico="{ item }">
                    <CState :values="item.estadoexamenfisico" xsmall></CState>
                </template>

                <template #edad_postulante_anos="{ item }">
                    <v-chip class="ma-2 py-0 my-0" label small outlined :set="isMen = (item.idTipoSexo == 1)"
                        :color="isMen ? 'primary' : 'error'">
                        <v-icon left>
                            {{ isMen ? 'mdi-face-man' : 'mdi-face-woman' }}
                        </v-icon>
                        <b>{{ item.edad_postulante_anos }}</b>
                    </v-chip>
                </template>
                <template #precalificacion="{ item }">
                    <CState :values="item.precalificacion" xsmall></CState>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" hiddeWatch permissions="bs.seleccion">
                        <template #opt.delete>
                            <v-btn @click="eliminar(item)" :disabled="!$can('bs.seleccion', 'E')" fab x-small
                                color="error" title="ELIMINAR">
                                <v-icon>mdi-delete</v-icon>
                            </v-btn>
                        </template>
                        <template #body.append>
                            <v-btn fab x-small color="warning" title="TICKET" @click="generateDoc(item.id)">
                                <v-icon>mdi-file-document </v-icon>
                            </v-btn>
                        </template>
                    </CDataActionsDial>
                    <!-- <CEmptyActionsBtn>
                        <template slot="appends">
                            <v-list-item :disabled="!item.show_btns.edit" v-if="barItem('bs.seleccion', 'Modificar')"
                                @click="$emit('click:crud', 'edit', item)">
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
                    </CEmptyActionsBtn> -->
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    data: () => ({
        title: "SELECCIÓN DONANTE",
        icon: "mdi-hand-coin",
        permissions: "Ventas",
        apiUrl: "/bancosangre/donacion/seleccion",
        form: new Form({
            hc: null,
            nroDocumento: null,
            fechaInicio: Moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: Moment().format('YYYY-MM-DD'),
            see_more: false,
        }),
        headers: [
            { text: "Fecha Solicitud", sortable: false, value: "fechaSolicitud", align: 'center' },
            { text: "Código Postulante", sortable: false, value: "codigoPostulante", align: 'center' },
            { text: "Código Donante", sortable: false, value: "codigoDonante", align: 'center' },
            { text: "N° Documento", sortable: false, value: "nroDocumento", align: 'center' },
            { text: "Postulante", sortable: false, value: "postulante" },
            { text: "Edad Años", sortable: false, value: "edad_postulante_anos", align: 'center'},
            { text: "Tipo Donante", sortable: false, value: "tipodonante_text", align: 'center'},
            { text: "Diferido", sortable: false, value: "motivo_diferido", align: 'center'},
            { text: "Exámen Fisico", sortable: false, value: "estadoexamenfisico", align: 'center'},
            { text: "Precalificación", sortable: false, value: "precalificacion", align: 'center'},
            { text: "Acciones", sortable: false, value: "actions", width: "2rem", align: 'center'},
        ]
    }),
    created() {
        // let temp = this.loadQueryFilter(this.form);
        // this.form = temp
        this.connectSocket();
    },
    beforeDestroy() {
        Echo.leave("bs");
    },
    methods: {
        connectSocket() {
            Echo.private('bs').listen(".solicituddonacion", (e) => {
                this.displayEvent(e);
            });
        },
        async getData(reset = true) {
            await this.$nextTick();
            await this.$refs.dataTable.getRecords(reset)
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        generateDoc(id) {
            window.open(`${this.apiUrl}/print/${id}`, "_blank");
        },
        async eliminar(item) {
            try {
                if (!confirm("¿Está seguro de eliminar este registro?")) return;
                let form = new Form(item);
                let { data } = await form.req(this.apiUrl, 'delete');
                await this.getData();
            } catch (error) {
                this.$toast('error', error);
            }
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

}
</script>

<style></style>
