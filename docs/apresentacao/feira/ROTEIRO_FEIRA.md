# Roteiro da mesa · apresentação em formato de feira (02/12/2026, 15:30 às 17:30)

Cada turma que chegar vê o mesmo ciclo, de **3 a 4 minutos**:

| Etapa | Tempo | O que acontece |
|---|---|---|
| 1. Boas-vindas | 10 s | Quem faz e o que é o LockMachine |
| 2. Vídeo no tablet | 1 min 12 s | `LockMachine-demonstracao.mp4` (sem som: quem apresenta pode comentar por cima) |
| 3. Ponte | 15 s | Por que a prensa impressa não está na mesa |
| 4. Leitora ao vivo | 1 min | Cartão liberado, cartão bloqueado e o histórico no app |
| 5. Fecho e perguntas | 30 s a 1 min | Frase final e QR do app |

Se a fila crescer: comece o vídeo para a turma seguinte enquanto termina as perguntas da anterior.
Turma com pressa: pule o vídeo e faça só a etapa 4 com as frases-chave.

## Papéis (sugestão: troquem a cada 30 minutos para descansar a voz)

| Papel | O que faz |
|---|---|
| Apresentador | Abre, faz a ponte e fecha. Começa com o Leonardo |
| Bancada | Aproxima os cartões e explica o que acendeu (o Cauê montou o teste dos LEDs) |
| App | Mostra o histórico no celular logado como administrador e o QR para baixar |
| Recepção | Chama a turma, dá play no vídeo e organiza a fila |

## O que falar

### 1. Boas-vindas (10 s)

> "Oi! Somos a LinkWave, do Técnico em Desenvolvimento de Sistemas. Nosso projeto é o LockMachine: um sistema que só deixa operar uma máquina quem está com o treinamento em dia. Primeiro um vídeo de um minuto, depois a leitora funcionando de verdade."

### 2. Vídeo (1 min 12 s)

Dê play e deixe rodar. O vídeo mostra, em ordem: o problema (NR-12, controle no papel), a prensa em miniatura projetada para impressão 3D, a Ana sendo **liberada** (torre verde, martelo desce), o Bruno sendo **bloqueado** (NR-12 vencida, torre vermelha), as telas reais do app e o QR para baixar.

### 3. Ponte (15 s)

> "Esse vídeo é a simulação do nosso projeto 3D: uma prensa em miniatura com a leitora dentro. A impressão 3D de todos os grupos entrou numa fila e a nossa não terminou a tempo. Então hoje a leitora está aberta, do jeito que fica dentro da caixa."

### 4. Leitora ao vivo (1 min)

Aponte cada peça: **ESP32** (o computadorzinho com Wi-Fi), **leitor RFID**, **LEDs** no lugar da torre de sinalização (verde, amarelo e vermelho) e o **servo**, que na caixa empurra o martelo da prensa.

1. **Cartão liberado** (o cartão de teste, UID 00 52 C2 80):
   > "Amarelo: ela está perguntando ao servidor pela internet. Verde, bip e o servo gira: liberado. Quem decidiu foi o servidor, conferindo no banco de dados."
2. **Cartão que não está cadastrado** (outro cartão, ou o do visitante, se for RFID de 13,56 MHz):
   > "Vermelho e três bipes: bloqueado, cartão desconhecido."
   Convide: "Quer testar com o seu cartão?"
3. **App** (celular): abra o Histórico no app do administrador.
   > "As duas tentativas que vocês acabaram de ver já estão aqui, com o horário e o motivo."

### 5. Fecho (15 s)

> "Resumindo: o cartão só diz quem é a pessoa, o servidor decide e tudo fica registrado. Sem capacitação válida, sem acesso. Se quiser, baixe o app pelo QR do banner."

## Frases-chave (todo mundo da equipe deve saber)

- O cartão só diz **quem** é a pessoa; quem **decide** é o servidor.
- **Na dúvida, bloqueia**: sem internet ou sem resposta do servidor, a máquina não libera.
- Toda tentativa fica registrada, liberada ou bloqueada, com o **motivo**.
- É um **MVP em desenvolvimento**: não substitui a NR-12, a análise de risco, as proteções físicas nem os intertravamentos.

## O que significa cada luz da leitora

| Luz | Significado |
|---|---|
| As três piscam juntas e bipa uma vez | Ligou e o leitor passou no autoteste |
| Vermelho fixo e um bipe ao ligar | O leitor RFID não respondeu: confira os fios do RC522 |
| Amarelo piscando | Conectando no Wi-Fi |
| Vermelho piscando | Perdeu o Wi-Fi: tudo é negado até a rede voltar |
| Amarelo fixo | Pronta, esperando cartão (ou consultando o servidor) |
| Verde, um bipe e o servo gira | Liberado |
| Vermelho e três bipes | Bloqueado |

## Perguntas prováveis (respostas curtas)

- **"Cadê a prensa?"** A impressão 3D não terminou a tempo. O projeto 3D está pronto (é o do vídeo) e a eletrônica que vai dentro dele é esta, funcionando.
- **"E se cair a internet?"** Bloqueia. Na dúvida, a máquina não libera. Dá para mostrar: a luz vermelha pisca sem Wi-Fi.
- **"Dá para burlar com outro cartão?"** O cartão só identifica. Cartão desconhecido é bloqueado, e cada tentativa fica registrada com o número do cartão.
- **"Por que não gravar a permissão no cartão?"** Porque cartão pode ser copiado e a validade do treinamento muda com o tempo. A decisão fica num lugar só: o servidor.
- **"Como o servidor decide?"** Cinco perguntas, sempre nessa ordem: o cartão está cadastrado? O operador está ativo? A máquina está disponível? Ele tem os treinamentos que a máquina exige? Estão dentro da validade? O primeiro "não" bloqueia e vira o motivo.
- **"O app é um APK de verdade?"** Sim: é instalável e assinado com a chave da equipe. Ele usa a Trusted Web Activity, tecnologia do Google que abre o nosso app web em tela cheia. É um código só para navegador e Android, e toda atualização chega sem reinstalar. A limitação é precisar de internet, mas o LockMachine precisa de qualquer jeito, porque quem libera é o servidor.
- **"Funciona numa máquina de verdade?"** O protótipo é de bancada. Numa máquina real, o relé teria que entrar no comando dela num projeto feito por quem é habilitado, respeitando a NR-12.
- **"Já está pronto?"** É um MVP em desenvolvimento. Site, app, servidor e leitora funcionam juntos; faltam os testes formais com evidências e a caixa impressa.
- **Para quem é técnico:** ESP32 com leitor MFRC522 (13,56 MHz) manda o UID por HTTPS para uma API em PHP; o banco é MySQL com 8 tabelas; o app é um PWA e virou APK pelo PWABuilder.

## Checklist

### Até as 15:00 (montagem)

- [ ] Protoboard com ESP32, leitor RFID, 3 LEDs com resistor, servo e buzzer, como no teste de 11/11 (`firmware/ligacoes/teste-leds.html`).
- [ ] Alimentação do ESP32 pelo notebook ou por um power bank, com cabo USB que passa dados e energia.
- [ ] Wi-Fi: o ESP32 só conecta na rede gravada em `segredos.h`. Se a feira for em outra rede, regrave com a rede de lá (veja o plano B).
- [ ] Dois cartões: o liberado (00 52 C2 80, ligado ao funcionário de teste "Leonardo") e um não cadastrado.
- [ ] Tablet com o vídeo **copiado para a memória** (não dependa da internet), brilho alto, "Não perturbe" ligado, tempo de tela no máximo e carregador.
- [ ] Celular com o app LockMachine (APK) logado como administrador, aberto no Histórico.
- [ ] Banner com o QR do app, e extensão ou benjamim para tomadas.

### 15:15 (ensaio)

- [ ] Ligue a leitora: as três luzes piscam (autoteste) e depois fica amarelo.
- [ ] Cartão liberado: verde, bip e servo. Cartão desconhecido: vermelho e três bipes.
- [ ] As duas tentativas aparecem no Histórico do app.
- [ ] Rode o vídeo inteiro uma vez no tablet.

## Plano B

| Problema | O que fazer |
|---|---|
| A leitora não sai do amarelo piscando, ou fica com o vermelho piscando (sem Wi-Fi) | Crie no celular um roteador (hotspot) com o **mesmo nome e senha** da rede gravada no ESP32, na faixa de **2,4 GHz** (o ESP32 não enxerga 5 GHz), e reinicie a placa. Enquanto isso, mostre o "na dúvida, bloqueia": é o comportamento seguro |
| O servidor não responde | Confira https://somoslinkwave.com.br/api/health.php no celular. Se estiver fora, mostre o vídeo e use "Simular leitura" no app quando voltar |
| O vermelho fica fixo e não sai | Leitor sem contato: confira os fios do RC522 (SDA 5, SCK 18, MOSI 23, MISO 19, RST 22, 3V3 e GND) |
| O ESP32 reinicia quando o servo gira | Troque a fonte: notebook na tomada ou power bank melhor |
| O tablet descarregou | Rode o vídeo no notebook ou no celular |
| Ninguém da equipe lembra de um detalhe | Diga que é um MVP em desenvolvimento e mostre o site: https://somoslinkwave.com.br/lockmachine.html |
