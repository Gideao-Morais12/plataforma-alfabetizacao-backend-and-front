<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Aluno</th>
                <th>Tempo restante status</th>
                <th>Status</th>

            </tr>
        </thead>
        <tbody>
            @foreach($alunos as $aluno)
              <tr>
                <td>{{ $aluno->nome}}</td>
                <td>{{ max($aluno->limite_minutos, 0)}} min</td>
                <td> 
                    @if($alunos->status_tempo === 'disponivel')
                      <span class = "badge bg-success">Ainda pode jogar</span>

                    @else
                       <span class ="badge bg-danger">Tempo esgotado<span>
                        @endif
                    </td>

                  </tr>
                  @endforeach
           </tbody>
</table>


        </tbody>
    </table>
    
</body>
</html>