<template>
    <v-speed-dial v-model="fab" :transition="transition" :direction="direction">
        <template v-slot:activator>
            <v-btn v-model="fab" color="primary" fab x-small text :disabled="disabled" title="ACCIONES">
                <v-icon v-if="fab">
                    mdi-close
                </v-icon>
                <v-icon v-else>
                    mdi-cog
                </v-icon>
            </v-btn>
        </template>
        <slot name="body">
            <slot name="body.append"></slot>
            <slot name="opt.watch">
                <v-tooltip bottom v-if="!(hiddeWatch || !can('C'))">
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn @click="$emit('click', 'read')" fab x-small color="primary" v-bind="attrs" v-on="on">
                            <v-icon>mdi-eye</v-icon>
                        </v-btn>
                    </template>
                    <span>VER</span>
                </v-tooltip>
            </slot>
            <v-tooltip bottom v-if="!(hiddeEdit || !can('M'))">
                <template v-slot:activator="{ on, attrs }">
                    <v-btn @click="$emit('click', 'edit')" fab x-small color="success" v-bind="attrs" v-on="on">
                        <v-icon>mdi-pencil</v-icon>
                    </v-btn>
                </template>
                <span>EDITAR</span>
            </v-tooltip>
            <slot name="opt.delete">
                <v-tooltip bottom v-if="!(hiddeDelete || !can('E'))">
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn @click="$emit('click', 'delete')" fab x-small color="error" v-bind="attrs" v-on="on">
                            <v-icon>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                    <span>ELIMINAR</span>
                </v-tooltip>
            </slot>
            <!-- <slot name="opt.watch">
                <v-btn @click="$emit('click', 'read')" v-if="!(hiddeWatch || !can('C'))" fab x-small color="primary"
                    title="VISUALIZAR">
                    <v-icon>mdi-eye</v-icon>
                </v-btn>
            </slot>
            <v-btn @click="$emit('click', 'edit')" v-if="!(hiddeEdit || !can('M'))" fab x-small color="warning"
                title="EDITAR">
                <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <slot name="opt.delete">
                <v-btn @click="$emit('click', 'delete')" v-if="!(hiddeDelete || !can('E'))" fab x-small color="error"
                    title="ELIMINAR">
                    <v-icon>mdi-delete</v-icon>
                </v-btn>
            </slot> -->
            <slot name="body.prepend"></slot>
        </slot>
    </v-speed-dial>
</template>

<script>
export default {
    props: {
        hiddeWatch: {
            type: Boolean,
            default: false,
        },
        hiddeEdit: {
            type: Boolean,
            default: false,
        },
        hiddeDelete: {
            type: Boolean,
            default: false,
        },
        permissions: {
            type: String,
        },
        direction: {
            type: String,
            default: "left",
        },
        disabled: {
            type: Boolean,
            default: false,
        },
        transition: {
            type: String,
            default: "slide-x-transition",
        },
    },
    data: () => ({
        fab: false,
    }),
    computed: {
        // hiddeWatchComp() {
        //     if (this.permissions) {
        //         return !this.$can(this.permissions, "Consultar") && this.hiddeWatch;
        //     }
        //     return this.hiddeWatch;
        // },
        // hiddeEditComp() {
        //     if (this.permissions) {
        //         return !this.$can(this.permissions, "Modificar") && this.hiddeEdit;
        //     }
        //     return this.hiddeEdit;
        // },
        // hiddeDeleteComp() {
        //     if (this.permissions) {
        //         return !this.$can(this.permissions, "Eliminar") && this.hiddeDelete;
        //     }
        //     return this.hiddeDelete;
        // },
    },
    methods: {
        can(action) {
            return this.permissions ? this.$can(this.permissions, action) : true;
        }
    },
}
</script>

<style></style>
