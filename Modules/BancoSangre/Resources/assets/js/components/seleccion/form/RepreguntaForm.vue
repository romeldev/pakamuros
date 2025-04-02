<template>
    <div>
        <v-dialog v-model="dialog" width="50rem">
            <template v-slot:activator="{ on, attrs }">
                <v-btn color="primary" dark v-bind="attrs" v-on="on" x-small>
                    RESPONDER
                </v-btn>
            </template>

            <v-card>
                <v-card-title>
                    <v-icon left>mdi-forum</v-icon>
                    RESPONDER LA PREGUNTA
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="dialog = false" >
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row dense>
                        <v-col cols="12" class="d-flex justify-center">
                            <h5 style="color: black;" class="text-center">{{ value.pregunta }}
                            <b>{{ value.repregunta }}</b></h5>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field hide-details clearable label="Respuesta" v-model="newRespuesta" outlined dense
                                append-outer-icon="mdi-plus-circle" @click:append-outer="addRespuesta()" :append-outer-icon-color="'primary'"
                                v-on:keyup.enter="addRespuesta()">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table dense :headers="RespHeaders" :items="value.respuestasRePregunta" :loading="loading" disable-sort
                                loading-text="Cargando..." :footer-props="{
                                    'items-per-page-options': [5],
                                }" :items-per-page="5" class="elevation-2 rounded">
                                <template v-slot:item.actions="{ item }">
                                    <v-btn icon x-small @click="removeRespuesta(item)"><v-icon
                                            color="error" small>mdi-delete</v-icon></v-btn>
                                </template></v-data-table>
                        </v-col>
                    </v-row>
                </v-card-text>
<!-- 
                <v-divider></v-divider>

                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="error" text @click="dialog = false"> Cerrar </v-btn>
                </v-card-actions> -->
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
export default {
    props: {
        value: { type: Object, default: new Object() },
    },
    data: () => ({
        dialog: false,
        loading: false,
        newRespuesta: null,
        RespHeaders: [],
    }),
    mounted() {
        this.RespHeaders = [
            { value: "respuesta", text: "Descripción" },
            { value: "actions", text: "Acciones", width: "2rem", align: 'center' },
        ];
    },
    methods: {
        addRespuesta() {
            if (!this.newRespuesta) return;
            let foundIndex = null;
            foundIndex = this.value.respuestasRePregunta.findIndex(
                (x) => x.respuesta === this.newRespuesta
            );
            if (foundIndex === -1) {
                this.value.respuestasRePregunta.push({ respuesta: this.newRespuesta.toUpperCase() });
                this.newRespuesta = null;
                this.$emit("updated");
            } else {
                window.alert("Respuesta ya registrada");
            }
        },
        removeRespuesta(item) {
            let foundIndex = null;
            foundIndex = this.value.respuestasRePregunta.findIndex(
                (x) => x.respuesta === item.respuesta
            );
            if (foundIndex != -1) {
                this.value.respuestasRePregunta.splice(foundIndex, 1);
                this.$emit("updated");
            }
        },
    },
};
</script>

<style></style>
