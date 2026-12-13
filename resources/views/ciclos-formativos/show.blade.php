<x-layout :titulo="'Vista detalle Ciclo Formativo ' . $id">
    <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-ciclo-formativo-detalle
            :cicloFormativo="$cicloFormativo"
            :codigoFamilia="$codigoFamilia"
            :id="$id"
        />
    </ul>
</x-layout>
