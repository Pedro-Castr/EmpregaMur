# 💼 EmpregaMur

**EmpregaMur** é uma plataforma web voltada para a conexão entre **empresas** e **candidatos** em busca de oportunidades de emprego. O sistema permite que usuários cadastrem seus currículos e experiências, enquanto empresas podem divulgar vagas e gerenciar seus processos seletivos.

Desenvolvido como parte do curso de Análise e Desenvolvimento de Sistemas na FASM, o projeto utiliza tecnologias amplamente aplicadas no mercado, com foco na prática e organização de código.

---

## 🛠️ Tecnologias Utilizadas

| Camada | Tecnologias |
|--------|-------------|
| **Backend** | PHP (com microframework **AtomPHP**, desenvolvido em sala de aula) |
| **Frontend** | HTML, CSS (via Bootstrap 5), JavaScript |
| **Banco de Dados** | TiDB (compatível com MySQL) |
| **Execução** | Docker (Apache + PHP 8.2) |

---

## 🗂 Estrutura do Projeto

- `app/`: arquivos principais do sistema (controllers, models, views)
- `public/`: arquivos públicos (imagens, CSS, JS)
- `core`: arquivos relacionados ao microframework

---

## ▶️ Como rodar

```bash
docker compose up --build
```

Acesse http://localhost:8080. Para publicar na internet, veja o [DEPLOY.md](DEPLOY.md).
