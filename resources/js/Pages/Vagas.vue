<template>
    <div>
        <header-vagas :usuarioLogado="usuarioLogado.name"></header-vagas>
        <div class="bg-gray-800" style="min-height: 265px;">
            <div class="container mx-auto p-5">
                <h3 class="text-gray-200 text-2xl">Carreiras na Spiral</h3>
                <hr class="bg-gray-200 mb-5">
                <p class="text-gray-200 text-lg">
                    Destacamos pessoas que vão além, <b class="text-white">originais, apaixonadas, proativas, comunicativas e flexíveis</b>. Pessoas com perfil <b class="text-white">analítico,
                    desafiador, investigativo, e crítico, boa capacidade de relacionamento, perfil hands on, versátil e muita vontade de fazer
                    acontecer</b>. Interesse em sistemas, tecnologias, novidades do <b class="text-white">ambiente digital e ferramentas ágeis</b>.<br><br>
                    Se você gosta de <b class="text-white">trabalhar em equipe</b> e possui <b class="text-white">inciativas para resolver problemas</b>, com certeza é a pessoa ideal para ser <span class="font-bold text-green-500">SPIRAL</span>.
                </p>
            </div>
        </div>
        <div class="bg-gray-700" style="min-height:522px;">
            <div class="container mx-auto p-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-gray-200 text-2xl">Vagas de emprego</h3>
                    <span class="text-gray-400 text-sm">{{ vagasFiltradas.length }} {{ vagasFiltradas.length === 1 ? 'vaga de emprego' : 'vagas de emprego' }}</span>
                </div>

                <input v-model="busca" class="w-full p-5 rounded mt-7" type="text" placeholder="Pesquisar vagas de emprego..." aria-label="Pesquisar vagas de emprego">

                <div class="grid grid-cols-3 gap-4 items-center mt-5 mb-8">
                    <select v-model="filtroLocal" class="pt-2 pb-2 pl-4 pr-4 rounded text-gray-500" aria-label="Local">
                        <option value="">Local</option>
                        <option v-for="local in opcoes('cidade')" :key="local" :value="local">{{ local }}</option>
                    </select>

                    <select v-model="filtroDepartamento" class="pt-2 pb-2 pl-4 pr-4 rounded text-gray-500" aria-label="Departamento">
                        <option value="">Departamento</option>
                        <option v-for="dep in opcoes('departamento')" :key="dep" :value="dep">{{ dep }}</option>
                    </select>

                    <select v-model="filtroTipo" class="pt-2 pb-2 pl-4 pr-4 rounded text-gray-500" aria-label="Tipo de emprego">
                        <option value="">Tipo de emprego</option>
                        <option v-for="tipo in opcoes('tipo_emprego')" :key="tipo" :value="tipo">{{ tipo }}</option>
                    </select>
                </div>
                
                <p v-if="vagas.length && !vagasFiltradas.length" class="text-gray-300">Nenhuma vaga bate com essa busca.</p>
                <div v-for="vaga in vagasFiltradas" :key="vaga.id" class="bg-gray-800 shadow-2xl p-3 rounded mb-4 cursor-pointer" v-on:click="mostrarVaga(vaga.id)">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-100 mt-3">{{ publicadoHa(vaga.created_at) }}</span>
                        <div class="flex justify-between items-center cursor-default">
                            <button v-on:click.stop="editarVaga(vaga.id)" class="mr-2 cursor-default" aria-label="Editar vaga"><i class="hover:text-green-500 cursor-default text-gray-200 far fa-edit"></i></button>
                            <button v-on:click.stop="deletarVaga(vaga)" class="cursor-default" aria-label="Excluir vaga"><i class="cursor-default hover:text-green-500 text-red-600 fas fa-trash-alt"></i></button>
                        </div>
                    </div>

                    <h2 class="text-xl text-green-500 font-bold">{{vaga.nome_vaga}}</h2>
                    <div class="mt-5 flex">
                        <span class="text-gray-100"> {{vaga.departamento}}  |  {{vaga.cidade}}, {{vaga.estado}}, {{vaga.pais}}  |  {{vaga.tipo_emprego}} </span>
                    </div>
                    <div v-if="vagaAberta === vaga.id" class="descricao mt-4 pt-4 border-t border-gray-600 text-gray-200" v-html="vaga.descricao_html"></div>
                </div>

            </div>
        </div>
        <footer-vagas></footer-vagas>
    </div>
</template>

<script>
import HeaderVagas from './HeaderVagas'
import FooterVagas from './FooterVagas'
export default {
    
    components: {
        'header-vagas': HeaderVagas,
        'footer-vagas': FooterVagas,
    },
    data() {
        return {
            vagas: [],
            usuarioLogado: [],
            busca: '',
            filtroLocal: '',
            filtroDepartamento: '',
            filtroTipo: '',
            vagaAberta: null,
        }
    },
    computed: {
        vagasFiltradas() {
            const termo = this.busca.trim().toLowerCase();
            return this.vagas.filter((vaga) =>
                (!termo || `${vaga.nome_vaga} ${vaga.descricao_formatada}`.toLowerCase().includes(termo)) &&
                (!this.filtroLocal || vaga.cidade === this.filtroLocal) &&
                (!this.filtroDepartamento || vaga.departamento === this.filtroDepartamento) &&
                (!this.filtroTipo || vaga.tipo_emprego === this.filtroTipo)
            );
        },
    },
    methods: {
        opcoes(campo) {
            return [...new Set(this.vagas.map((vaga) => vaga[campo]))].sort();
        },
        publicadoHa(data) {
            const dias = Math.floor((Date.now() - new Date(data).getTime()) / 86400000);
            if (dias <= 0) return 'Publicado hoje';
            if (dias === 1) return 'Publicado ontem';
            return `Publicado há ${dias} dias`;
        },
        editarVaga(vagaId) {
            window.location.assign(`/vagas/editar/${vagaId}`);
        },
        deletarVaga(vaga) {
            if (!window.confirm(`Excluir a vaga "${vaga.nome_vaga}"?`)) return;
            axios.delete(`/api/vagas/${vaga.id}`).then(() => {
                this.vagas = this.vagas.filter((v) => v.id !== vaga.id);
            });
        },
        mostrarVaga(vagaId) {
            this.vagaAberta = this.vagaAberta === vagaId ? null : vagaId;
        },
    },
    mounted() {
        axios.get('/api/usuario').then(response => {
            this.usuarioLogado = response.data.usuarioLogado;
        });
        axios.get('/api/vagas/resgatarVagas').then(response => {
            this.vagas = response.data.vagas
        });
    },
}
</script>

<style>
.descricao ul { list-style: disc; padding-left: 1.25rem; }
.descricao p { margin-bottom: .6rem; }
</style>