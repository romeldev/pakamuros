<template>
    <v-card flat tile>
        <v-card-text>
           <v-switch dense hide-details="auto"
                v-model="darkTheme"
                inset class="mt-1 custom-checkbox"
                label="Tema oscuro"
                true-value="1"
                false-value="0"
            ></v-switch>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';
export default {

    data() {
        return {

        }
    },

    mounted() {
        this.$vuetify.theme.dark = this.darkTheme==1;
    },

    computed: {
        ...mapState({
            _darkTheme: state => state.config.darkTheme,
        }),

        darkTheme: {
            get() {
                return this._darkTheme;
            },
            set(val) {
                this.$vuetify.theme.dark = val==1
                this.$store.commit('SET_DARK_THEME', val);
            },
        },
    },
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
