# 💼 EmpregaMur

Procurar emprego (ou procurar alguém para contratar) não precisava ser tão complicado. O **EmpregaMur** nasceu dessa ideia: um lugar simples onde quem busca uma oportunidade e quem tem uma vaga aberta conseguem se encontrar.

Fiz este projeto durante o curso de Análise e Desenvolvimento de Sistemas na FASM. Tempos depois, voltei a ele para arrumar a casa e colocar no ar, para que qualquer pessoa possa experimentar.

## 👉 [Experimente agora](https://empregamur.onrender.com)

Não precisa criar conta. Na tela de login, é só clicar em **Entrar como Candidato** ou **Entrar como Empresa**.

> ⏳ O site usa um plano gratuito de hospedagem e "cochila" quando fica um tempo sem visitas. Se o primeiro acesso demorar cerca de um minuto, é só esperar que ele acorda.

Todos os dados que você vai ver são fictícios. Se for criar uma conta, não use informações reais.

---

## O que dá para fazer

**Se você está procurando emprego**

- Montar seu currículo, com foto, escolaridade, experiências e cursos
- Procurar vagas e filtrar por tipo de contrato (CLT, PJ ou estágio) e modalidade (presencial, semipresencial ou remoto)
- Se candidatar com um clique

**Se você está contratando**

- Criar o perfil da sua empresa
- Publicar vagas e definir até quando ficam abertas
- Ver quem se candidatou, abrir o currículo e chamar a pessoa por e-mail ou WhatsApp

**E para todo mundo**

Há um feed onde candidatos e empresas publicam novidades, com texto e imagem.

---

## Como foi feito

| Parte          | Tecnologia                                                              |
| -------------- | ----------------------------------------------------------------------- |
| Back-end       | PHP 8.2, com o microframework **AtomPHP**, desenvolvido em sala de aula |
| Front-end      | HTML, CSS, JavaScript e Bootstrap 5                                     |
| Banco de dados | TiDB (compatível com MySQL)                                             |
| Hospedagem     | Docker no Render, com o banco no TiDB Cloud                             |

O projeto segue o padrão MVC:

- `app/`: o sistema em si (controllers, models e views)
- `core/`: o microframework
- `public/`: o que o navegador acessa (imagens, CSS e JavaScript)

### Do meu computador para a internet

O EmpregaMur foi escrito para rodar no meu próprio computador, com Windows e WAMP. Publicá-lo exigiu mais do que subir os arquivos:

- Ajustar nomes de arquivos que o Windows aceitava, mas o Linux não
- Levar para o PHP a lógica que ficava em triggers e eventos do banco, que o TiDB não suporta
- Reforçar a segurança, para que cada pessoa só consiga mexer no que é dela

---

## Quer rodar aí?

Você só precisa do Docker:

```bash
git clone https://github.com/Pedro-Castr/EmpregaMur.git
cd EmpregaMur
docker compose up --build
```

Depois é só abrir http://localhost:8080. O banco já vem com os dados de demonstração.
