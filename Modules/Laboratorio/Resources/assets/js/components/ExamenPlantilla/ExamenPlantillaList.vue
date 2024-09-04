<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter v-model="form.seeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="4">
                        <v-text-field label="Descripcion" v-model="form.Descripcion" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template #Activo="{ item }">
                    <v-chip :color="item.Activo ? 'success' : 'error'" x-small outlined label>
                        {{ item.Activo ? 'ACTIVO' : 'INACTIVO' }}
                    </v-chip>
                </template>
                <template #TienePlantilla="{ item }">
                    <v-chip :color="item.TienePlantilla ? 'primary' : ''" x-small outlined>
                        {{ item.TienePlantilla ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #Confidencial="{ item }">
                    <v-chip :color="item.Confidencial ? 'primary' : ''" x-small outlined>
                        {{ item.Confidencial ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #Automatico="{ item }">
                    <v-chip :color="item.Automatico ? 'primary' : ''" x-small outlined>
                        {{ item.Automatico ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" hiddeDelete
                        :permissions="permissions" />
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>

</template>

<script>
export default {
    data: () => ({
        permissions: 'LabPlantillas',
        title: "Examenes de Laboratorio",
        icon: "mdi-clipboard-check-outline",
        apiUrl: "/lab/plantilla/examen",
        form: new Form({
            seeMore: true,
            Descripcion: null,
        }),
        headers: [
            { text: "Id", value: "IdExamenPlantilla" },
            { text: "Descripcion", value: "Descripcion" },
            { text: "CodigoCPT", value: "Codigo" },
            { text: "Estado", value: "Activo" },
            { text: "Confidencial", value: "Confidencial" },
            { text: "Area", value: "Area" },
            { text: "TienePlantilla", value: "TienePlantilla" },
            // { text: "Child", value: "Child" },
            { text: "Prioridad", value: "Prioridad" },
            { text: "Automatico", value: "Automatico" },
            { text: "CustomView", value: "CustomView" },
            { text: "Actions", value: "actions" },
        ]
    }),
    methods: {
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        clearForm() {
            this.form.reset();
            this.$refs.dataTable.clearFilters();
            this.getData();
        },
    },

}
</script>

<style></style>
