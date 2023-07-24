<template>
    <v-dialog v-model="dialog" scrollable persistent :max-width="dialogWidth" :fullscreen="fullscreen">
        <v-card :loading="loading">
            <v-card-title class="pb-0">
                <slot name="title">
                    <span class="headline">
                        <v-icon left>
                            {{ icon }}
                        </v-icon>
                        {{ title }}
                    </span>
                </slot>
                <slot name="titleappend"></slot>
                <v-spacer></v-spacer>

                <v-btn elevation="0" fix x-small fab @click="$emit('click-close')" :disabled="saving" color="error"
                    title="Cerrar">
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <slot name="extratitleappend"></slot>
            <hr class="my-0" />
            <v-card-text class="pt-5">
                <div class="row">
                    <div class="col-12">
                        <slot name="body"> forms here... </slot>
                    </div>
                    <div v-if="showReqMssg" class="col-12">
                        <small>*Campos requeridos</small>
                    </div>
                </div>
            </v-card-text>
            <v-divider></v-divider>

            <v-card-actions>
                <slot name="actionsprependspacer"></slot>
                <v-spacer></v-spacer>
                <slot name="actionsprepend"></slot>
                <slot name="actions">
                    <v-btn text @click="$emit('click-submit', 'create')" color="primary" v-if="action === 'create'"
                        :disabled="saving" :loading="saving">Crear</v-btn>
                    <v-btn text @click="$emit('click-submit', 'delete')" color="error" v-if="action === 'delete'"
                        :disabled="saving" :loading="saving">Eliminar</v-btn>
                    <v-btn text @click="$emit('click-submit', 'edit')" color="success" v-if="action === 'edit'"
                        :disabled="saving" :loading="saving">Editar</v-btn>
                </slot>
                <slot name="actionsappend"></slot>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        icon: {
            type: String,
            default: null,
        },

        title: {
            type: String,
            default: "List",
        },

        resource: {
            type: String,
            default: "foo",
        },

        loading: {
            type: Boolean,
            default: false,
        },

        saving: {
            type: Boolean,
            default: false,
        },

        dialog: {
            type: Boolean,
            default: true,
        },

        dialogWidth: {
            type: String,
            default: "500",
        },

        action: {
            type: String,
            default: null,
        },

        fullscreen: {
            type: Boolean,
            default: false,
        },

        showReqMssg: {
            type: Boolean,
            default: true,
        },
    },
};
</script>
