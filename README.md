# Usando bibliotecas C no PHP com FFI (Linux)

Este documento descreve, de forma **objetiva e humana**, como utilizar código escrito em **C** dentro do **PHP**, por meio de bibliotecas compartilhadas (`.so`) e da funcionalidade **FFI (Foreign Function Interface)**.

O foco aqui não é ensinar C ou PHP do zero, mas explicar **o fluxo, os comandos envolvidos e o porquê de cada etapa**.

---

## Visão geral

A arquitetura funciona da seguinte forma:

- O **PHP** é o processo principal
- Ele carrega uma biblioteca compilada em **C** (`.so`)
- As funções C são chamadas diretamente em memória

Não há criação de novos processos, nem uso de `exec`, `shell` ou IPC. A comunicação é direta e rápida.

---

## Requisitos do ambiente

Antes de tudo, é necessário ter as ferramentas básicas instaladas.

### Instalação das dependências

```bash
sudo apt update
sudo apt install build-essential php php-cli
```

**O que cada item faz:**
- `build-essential`: fornece o compilador `gcc` e ferramentas de build
- `php`: instala o interpretador PHP
- `php-cli`: permite rodar PHP pelo terminal (CLI)

Não é necessário servidor web (Apache, Nginx) para este uso.

---

## Habilitando o FFI no PHP

O FFI vem com o PHP, mas pode estar desabilitado por padrão.

No arquivo `php.ini`, ajuste:

```ini
ffi.enable=true
```

Depois, confirme se está ativo:

```bash
php -i | grep FFI
```

Se aparecer como habilitado, o PHP está pronto para carregar bibliotecas C.

---

## Compilando o código C em uma biblioteca

O código C não será executado diretamente. Ele é transformado em uma **biblioteca compartilhada** (`.so`).

### Comando de compilação

```bash
gcc -shared -fPIC -o libmemory.so memory.c
```

**Explicação dos parâmetros:**
- `-shared`: indica que o resultado será uma biblioteca compartilhada
- `-fPIC`: gera código independente de posição (obrigatório para `.so`)
- `-o libmemory.so`: nome do arquivo final

Esse arquivo será carregado pelo PHP em tempo de execução.

---

## Verificando funções exportadas

Após compilar, é importante confirmar se as funções realmente ficaram visíveis.

### Comando

```bash
nm -D libmemory.so
```

Esse comando lista os **símbolos exportados** pela biblioteca.

Na prática, ele responde à pergunta:
> “Quais funções o PHP conseguirá enxergar?”

Se uma função não aparecer aqui, ela **não poderá ser chamada via FFI**.

Regra prática:
> Se o `nm` não mostra, o FFI não chama.

---

## Uso no PHP (conceito)

No PHP, o FFI funciona como uma ponte.

Você informa ao PHP:
- qual biblioteca carregar
- quais funções existem nela
- quais são os tipos de entrada e saída

O PHP então chama essas funções diretamente, como se fossem internas.

Esse contrato é explícito e precisa estar correto. O PHP **não adivinha** os tipos.

---

## O que é FFI

FFI significa **Foreign Function Interface**.

Em termos simples:
> É o mecanismo que permite ao PHP chamar funções escritas em C.

Ele é rápido porque:
- não cria novos processos
- não envolve serialização
- opera diretamente na memória

---

## Sobre performance

O FFI é altamente performático quando usado corretamente.

Ele é indicado para:
- acesso a informações do sistema (ex: `/proc`)
- algoritmos computacionalmente pesados
- reaproveitamento de bibliotecas C existentes

Não é indicado para:
- chamadas muito pequenas em loops gigantes
- lógica de negócio
- ambientes compartilhados sem controle

A regra geral é:
> Poucas chamadas PHP → C, muito trabalho feito no C.

---
