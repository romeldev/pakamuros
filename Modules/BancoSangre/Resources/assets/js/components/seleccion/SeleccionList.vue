<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable :crud="$can('OrdenesPatologia', 'A')" @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="1">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="FECHA INICIAL" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="FECHA FINAL" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch saveQuery loadQuery
                :filters="form">
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    data: () => ({
        apiUrl: "bancosangre/donacion/seleccion",
        form: new Form({
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        headers: [
            { text: "F. Solicitud", sortable: false, value: "fechaSolicitud" },
            { text: "Codigo Post.", sortable: false, value: "codigoPostulante" },
            { text: "Postulante", sortable: false, value: "postulante", },
            { text: "E.Años", sortable: false, value: "edad_postulante_anos", },
            { text: "Tip. Don.", sortable: false, value: "tipodonante_text", },
            { text: "Diferido", sortable: false, value: "motivo_diferido", },
            { text: "Exam. Fisico", sortable: false, value: "estadoexamenfisico", },
            { text: "Precalificación", sortable: false, value: "precalificacion", },
            { text: "", sortable: false, value: "actions", },
        ]
    }),

}
</script>

<style></style>
