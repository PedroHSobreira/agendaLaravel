<x-layout titulo="Consultar">
    @csrf
    <div class="mb-3">
        <table class="table">
            <thread>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Data</th>
                    <th scope="col">Descrição</th>
                    <th scope="col">Modificar</th>
                </tr>
            </thread>
            <tbody>
                @foreach ($ids as $id)
                <tr>
                    <td scope="row">{{$id->id}}</td>
                    <td scope="row">{{$id->dataEvento}}</td>
                    <td scope="row">{{$id->descricao}}</td>
                    <td>
                        <a class="btn btn-primary" href="/editar/{{$id->id}}">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                    </td>
                <tr>
                @endforeach
            </tbody>
        </table>

        <a class="btn btn-primary" href="../">Voltar</a>
    </div>
</x-layout>