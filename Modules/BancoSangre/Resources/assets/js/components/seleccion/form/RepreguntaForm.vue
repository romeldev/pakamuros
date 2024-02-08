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
                    {{ value.pregunta }}
                    <b>{{ value.repregunta }}</b>
                </v-card-title>
                <v-card-title>
                    <v-text-field solo single-line hide-details clearable label="Respuesta" v-model="newRespuesta"
                        append-outer-icon="mdi-plus-circle-outline" @click:append-outer="addRespuesta()"
                        v-on:keyup.enter="addRespuesta()">
                    </v-text-field></v-card-title>
                <v-card-text>
                    <div class="row">
                        <div class="col-12">
                            <v-data-table dense :headers="RespHeaders" :items="value.respuestasRePregunta" :loading="loading"
                                loading-text="Cargando..." :footer-props="{
                                    'items-per-page-options': [5],
                                }" :items-per-page="5">
                                <template v-slot:item.actions="{ item }">
                                    <v-btn icon @click="removeRespuesta(item)"><v-icon
                                            color="error">mdi-minus-circle-outline</v-icon></v-btn>
                                </template></v-data-table>
                        </div>
                    </div>
                </v-card-text>

                <v-divider></v-divider>

                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="error" text @click="dialog = false"> Cerrar </v-btn>
                </v-card-actions>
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
            { value: "respuesta", text: "Descripcion" },
            { value: "actions", text: "", width: "2rem" },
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
