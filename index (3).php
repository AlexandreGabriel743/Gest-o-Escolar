<?php
// Saber em Jogo — Edição Espacial em Tela Cheia (arquivo único para InfinityFree)
// Salve este arquivo como index.php dentro de htdocs/
// Banco completo: 256 questões únicas (64 por área)

$QUESTIONS_JSON = <<<'JSON'
[
  ["tech-01","tech","Redes e Protocolos","Fácil","Qual protocolo transfere páginas web com criptografia entre navegador e servidor?","HTTPS","FTP","SMTP","DHCP","HTTPS é o protocolo HTTP protegido por TLS, responsável por cifrar os dados trafegados entre o navegador e o servidor."],
  ["tech-02","tech","Hardware","Fácil","Na computação, a sigla CPU significa:","Unidade Central de Processamento","Controle Principal de Usuário","Central de Programas Unificados","Circuito de Processamento Útil","A CPU executa instruções aritméticas, lógicas e de controle que fazem os programas funcionarem."],
  ["tech-03","tech","Fundamentos","Fácil","Qual sistema numérico é a base dos computadores digitais?","Binário","Decimal","Octal","Romano","Os circuitos digitais operam com dois estados elétricos distintos, representados pelos dígitos 0 e 1."],
  ["tech-04","tech","Hardware","Fácil","Qual dispositivo de armazenamento NÃO utiliza partes mecânicas móveis?","SSD","HD convencional","Disquete","CD-ROM","O SSD emprega memória flash em estado sólido, resultando em maior velocidade, silêncio e resistência a impactos."],
  ["tech-05","tech","Segurança Digital","Fácil","O que caracteriza um ataque de phishing?","Enganar a vítima imitando fontes confiáveis para roubar dados","Compactar arquivos do sistema para economizar espaço","Aumentar a velocidade da conexão por meio de proxy","Criar cópias de segurança automáticas em nuvem","Mensagens urgentes com links falsos e pedidos de senha são os sinais mais comuns de phishing."],
  ["tech-06","tech","Desenvolvimento Web","Fácil","Qual linguagem estrutura semanticamente o conteúdo de páginas web?","HTML","SQL","Python","Java","HTML define a estrutura (títulos, parágrafos, links), CSS cuida do estilo visual e JavaScript controla a interatividade."],
  ["tech-07","tech","Redes e Protocolos","Fácil","Qual é a principal função de um endereço IP em uma rede?","Identificar um dispositivo para rotear pacotes de dados","Criptografar senhas salvas no navegador","Ampliar o alcance físico de antenas Wi-Fi","Gerenciar cookies de sessões antigas","Assim como um endereço postal, o IP indica a origem e o destino dos pacotes transmitidos na rede."],
  ["tech-08","tech","Segurança Digital","Fácil","Qual é o papel de um firewall em redes corporativas e domésticas?","Filtrar o tráfego de rede segundo regras de segurança","Resfriar automaticamente o processador","Desfragmentar discos rígidos mecânicos","Converter imagens pesadas em formatos leves","O firewall inspeciona conexões de entrada e saída para bloquear acessos não autorizados."],
  ["tech-09","tech","Segurança Digital","Médio","O ataque que sequestra arquivos por criptografia e exige resgate financeiro é chamado de:","Ransomware","Spyware","Adware","Keylogger","O ransomware impede o acesso aos dados da vítima até que uma chave de descriptografia seja obtida; backups isolados mitigam o impacto."],
  ["tech-10","tech","Redes e Protocolos","Médio","Qual serviço traduz nomes de domínio fáceis (como exemplo.com.br) em endereços IP?","DNS","SSH","NTP","POP3","O DNS funciona como uma lista telefônica da internet, permitindo que pessoas usem nomes em vez de sequências numéricas."],
  ["tech-11","tech","Hardware","Médio","Por que a memória RAM é classificada como volátil?","Perde os dados armazenados quando o computador é desligado","Aumenta de capacidade conforme a temperatura da placa-mãe","Funciona apenas quando conectada diretamente à internet","Permite apenas leitura e nunca aceita gravação de dados","A RAM precisa de energia elétrica contínua para manter informações temporárias dos programas em execução."],
  ["tech-12","tech","Banco de Dados","Médio","Em bancos de dados relacionais, qual comando SQL consulta registros de uma tabela?","SELECT","DELETE","INSERT","DROP","SELECT recupera linhas de acordo com critérios; INSERT adiciona, DELETE remove e DROP apaga a estrutura da tabela."],
  ["tech-13","tech","Segurança Digital","Médio","A autenticação em dois fatores (2FA) aumenta a segurança porque exige:","Evidências de categorias diferentes, como senha e código temporário","Duas senhas idênticas digitadas em abas separadas","O uso obrigatório do mesmo computador em todas as sessões","A desativação da criptografia no navegador","Combinar algo que você sabe (senha) com algo que você possui (app autenticador ou chave física) dificulta invasões."],
  ["tech-14","tech","Engenharia de Software","Médio","No controle de versão com Git, qual é a finalidade de um branch (ramo)?","Desenvolver alterações isoladamente sem afetar o código principal","Compactar o banco de dados de produção","Substituir a linguagem de programação do projeto","Gerenciar automaticamente o consumo de memória RAM","Branches permitem criar recursos ou correções em paralelo e depois integrá-los com revisão."],
  ["tech-15","tech","Computação em Nuvem","Médio","No modelo SaaS (Software as a Service), o usuário:","Acessa aplicativos prontos pela internet sem gerenciar servidores","Compra e instala servidores físicos na própria sede","Programa diretamente o firmware dos roteadores do provedor","Mantém o sistema operacional do datacenter atualizado manualmente","E-mails na nuvem e editores colaborativos online são exemplos clássicos de software como serviço."],
  ["tech-16","tech","Desenvolvimento Web","Médio","Qual código de status HTTP indica que um recurso solicitado não foi encontrado?","404","200","301","500","200 significa sucesso, 301 redirecionamento permanente, 404 recurso inexistente e 500 erro interno no servidor."],
  ["tech-17","tech","Legislação Digital","Médio","No Brasil, qual lei regulamenta o tratamento e a proteção de dados pessoais?","LGPD (Lei 13.709/2018)","Código de Defesa da Internet","Lei de Patentes Digitais","Estatuto da Telecomunicação","A Lei Geral de Proteção de Dados garante direitos como acesso, correção e eliminação de dados pessoais mediante bases legais."],
  ["tech-18","tech","Redes e Protocolos","Médio","Qual é a função do protocolo DHCP em uma rede local?","Atribuir automaticamente endereços IP e configurações aos dispositivos","Enviar mensagens de e-mail para servidores externos","Realizar backup incremental de pastas compartilhadas","Gerar certificados digitais para sites comerciais","O DHCP evita que o administrador precise configurar manualmente o IP de cada aparelho conectado."],
  ["tech-19","tech","Inteligência Artificial","Médio","No aprendizado de máquina supervisionado, o modelo é treinado com:","Exemplos rotulados contendo entradas e respostas esperadas","Dados sem nenhum rótulo ou referência de saída","Regras escritas à mão sem uso de dados históricos","Apenas códigos binários gerados aleatoriamente","Com dados rotulados, o algoritmo ajusta parâmetros para prever classes ou valores em novos casos."],
  ["tech-20","tech","Segurança Digital","Médio","Qual prática diferencia corretamente o hash criptográfico da criptografia reversível?","O hash gera um resumo unidirecional que não pode ser revertido para o texto original","O hash sempre pode ser desfeito usando a mesma senha do usuário","A criptografia reversível apaga o arquivo original durante o envio","O hash é usado apenas para comprimir vídeos em alta definição","Hashes como SHA-256 e algoritmos de senha como scrypt/bcrypt verificam integridade e credenciais sem guardar o texto puro."],
  ["tech-21","tech","Banco de Dados","Difícil","Qual propriedade garante que uma chave primária em banco relacional identifique cada linha de forma única?","Unicidade e não nulidade (NOT NULL)","Permissão para valores duplicados entre linhas vizinhas","Armazenamento obrigatório em formato de texto longo","Alteração automática do valor a cada consulta SELECT","Uma chave primária não pode se repetir nem ser nula, assegurando integridade de entidade."],
  ["tech-22","tech","Desenvolvimento Web","Difícil","O que é uma vulnerabilidade de Cross-Site Scripting (XSS)?","Injeção de scripts maliciosos executados no navegador de outros usuários","Falha física na fonte de alimentação do servidor","Excesso de resolução em imagens publicadas no site","Uso de HTTPS em páginas estáticas de documentação","Escapar corretamente dados exibidos na interface e evitar inserção direta de HTML não confiável previne XSS."],
  ["tech-23","tech","Banco de Dados","Difícil","Para evitar ataques de SQL Injection em aplicações, a boa prática essencial é:","Usar consultas parametrizadas (prepared statements)","Concatenar diretamente entradas do usuário na string SQL","Esconder o endereço IP do servidor em comentários HTML","Salvar todas as senhas em texto simples na mesma tabela","Parâmetros separam comandos SQL dos dados enviados, impedindo que entradas alterem a estrutura da consulta."],
  ["tech-24","tech","Algoritmos","Difícil","Qual estrutura de dados segue rigorosamente a regra LIFO (último a entrar, primeiro a sair)?","Pilha (Stack)","Fila (Queue)","Árvore binária de busca","Grafo ponderado","Pilhas são usadas no histórico de \"Desfazer\" e na pilha de chamadas de funções."],
  ["tech-25","tech","Algoritmos","Difícil","Qual é a complexidade de tempo da busca binária em um vetor já ordenado de n elementos?","O(log n)","O(n²)","O(n!)","O(n)","A busca binária descarta metade do intervalo restante a cada comparação, crescendo logaritmicamente."],
  ["tech-26","tech","Redes e Protocolos","Médio","Qual diferença fundamental existe entre os protocolos TCP e UDP?","TCP garante entrega ordenada e confirmação; UDP prioriza menor latência sem confirmação","UDP só funciona em redes cabeadas e TCP apenas em Wi-Fi","TCP não utiliza portas de comunicação","UDP criptografa automaticamente todos os dados trafegados","TCP é ideal para páginas web e arquivos; UDP costuma ser usado em chamadas de voz, vídeo e jogos online."],
  ["tech-27","tech","Sistemas Operacionais","Médio","Qual é o papel principal do kernel em um sistema operacional?","Gerenciar recursos de hardware como CPU, memória e dispositivos de E/S","Editar planilhas e documentos de texto para o usuário","Substituir o navegador para abrir sites externos","Fornecer bateria extra para computadores portáteis","O kernel atua como ponte segura entre os programas e o hardware físico da máquina."],
  ["tech-28","tech","Segurança Digital","Difícil","Na criptografia assimétrica, se Alice quer enviar uma mensagem secreta apenas para Bob, ela cifra com:","A chave pública de Bob","A própria chave pública de Alice","Uma senha em texto simples enviada no assunto","A chave privada de Alice","Quem cifra com a chave pública de Bob garante que somente a chave privada de Bob consiga decifrar a mensagem."],
  ["tech-29","tech","Inteligência Artificial","Difícil","Em aprendizado de máquina, o que caracteriza o overfitting (sobreajuste)?","O modelo decora o conjunto de treino e perde desempenho em dados novos","O modelo ignora completamente todos os dados de entrada","O computador fica sem espaço físico para armazenar gráficos","O algoritmo executa apenas em servidores de nuvem pública","O overfitting acontece quando o modelo se ajusta até ao ruído do treino; validação cruzada e regularização ajudam a evitá-lo."],
  ["tech-30","tech","Cultura Digital","Fácil","O que significa um software ser de código aberto (open source)?","Seu código-fonte pode ser inspecionado, modificado e distribuído conforme a licença","Ele nunca recebe atualizações de segurança","Só pode ser executado sem conexão à rede","É obrigatório pagar assinatura mensal para abrir arquivos","Projetos open source permitem transparência e colaboração comunitária sob licenças como MIT ou GPL."],
  ["tech-31","tech","Acessibilidade Digital","Médio","Para tornar uma imagem informativa acessível a leitores de tela na web, deve-se incluir:","Texto alternativo descritivo no atributo alt","Apenas uma borda colorida ao redor da imagem","Tamanho de fonte inferior a 8 pixels","Animação contínua em loop infinito","O atributo alt permite que tecnologias assistivas descrevam o conteúdo visual para pessoas com deficiência visual."],
  ["tech-32","tech","Computação em Nuvem","Difícil","Qual prática define o conceito de backup seguindo a regra 3-2-1?","3 cópias dos dados, em 2 tipos de mídia diferentes, sendo 1 fora do local principal","3 senhas curtas trocadas a cada 2 meses em 1 único computador","3 servidores ligados em paralelo na mesma sala sem redundância externa","2 backups no mesmo disco rígido apagados após 1 dia","Manter cópias diversificadas e uma cópia externa protege contra falhas físicas, incêndios e ataques de ransomware."],
  ["tech-33","tech","Hardware","Fácil","Qual componente gráfico é especializado em processar imagens, jogos e cálculos paralelos?","GPU (Placa de vídeo)","Fonte ATX","Placa de som","Controlador SATA","A GPU possui milhares de núcleos otimizados para operações paralelas, essenciais em gráficos 3D e inteligência artificial."],
  ["tech-34","tech","Fundamentos","Fácil","Quantos bits formam exatamente 1 byte?","8 bits","4 bits","16 bits","10 bits","O byte é a unidade básica de agrupamento de bits, capaz de representar 256 combinações diferentes (0 a 255)."],
  ["tech-35","tech","Desenvolvimento Web","Fácil","Qual tecnologia define cores, fontes, espaçamentos e layout visual de páginas web?","CSS","SQL","DNS","XML","Enquanto o HTML estrutura o conteúdo, o CSS (Cascading Style Sheets) controla toda a apresentação visual."],
  ["tech-36","tech","Redes e Protocolos","Fácil","Qual padrão de conexão sem fio de curto alcance é muito usado em fones, teclados e smartwatches?","Bluetooth","Fiber Channel","Ethernet","Coaxial","O Bluetooth foi projetado para comunicação sem fio de baixo consumo de energia entre dispositivos próximos."],
  ["tech-37","tech","Segurança Digital","Fácil","O que significa manter um sistema operacional e aplicativos sempre atualizados?","Corrigir falhas conhecidas de segurança e melhorar a estabilidade","Apagar automaticamente todas as fotos pessoais","Impedir que o computador se conecte ao Wi-Fi","Trocar o idioma do teclado toda semana","Atualizações distribuem patches que fecham brechas exploradas por malwares e vírus."],
  ["tech-38","tech","Armazenamento","Fácil","Qual formato de arquivo é amplamente usado para compactar vários documentos em um único pacote?","ZIP","MP3","PNG","TXT","Arquivos ZIP agrupam e reduzem o tamanho total de pastas e documentos para facilitar o envio."],
  ["tech-39","tech","Desenvolvimento Web","Fácil","Qual protocolo inseguro antecedeu o HTTPS na transferência de páginas web?","HTTP","SSH","POP3","ARP","O HTTP envia dados em texto claro, permitindo interceptação; o HTTPS adiciona camada TLS criptografada."],
  ["tech-40","tech","Cultura Digital","Fácil","O que é um navegador (browser)?","O programa usado para acessar e exibir páginas e aplicações na web","O cabo que liga o monitor à tomada elétrica","O chip responsável apenas pelo relógio interno","O servidor físico onde ficam os bancos de dados","Navegadores interpretam HTML, CSS e JavaScript para renderizar sites interativos."],
  ["tech-41","tech","Redes e Protocolos","Médio","Qual porta padrão é utilizada pelo protocolo HTTPS na internet?","443","80","22","21","HTTP usa a porta 80, HTTPS usa a 443, SSH usa a 22 e FTP normalmente utiliza a 21."],
  ["tech-42","tech","Redes e Protocolos","Médio","Qual é a principal finalidade de uma VPN (Rede Privada Virtual)?","Criar um túnel criptografado entre o dispositivo e um servidor remoto","Aumentar fisicamente a memória RAM do notebook","Substituir a bateria por energia solar","Desativar o firewall do roteador doméstico","A VPN protege o tráfego em redes públicas como Wi-Fi de aeroportos e permite acesso seguro a redes corporativas."],
  ["tech-43","tech","Desenvolvimento Web","Médio","Qual formato leve de troca de dados é amplamente usado em APIs modernas por ser legível por humanos?","JSON","BMP","WAV","EXE","JSON organiza informações em pares chave-valor e listas, sendo suportado nativamente pela maioria das linguagens."],
  ["tech-44","tech","Desenvolvimento Web","Médio","Em uma API REST, qual método HTTP é normalmente usado para solicitar (ler) um recurso?","GET","POST","DELETE","PATCH","GET consulta dados sem alterar o estado do servidor; POST cria, PUT/PATCH atualizam e DELETE remove."],
  ["tech-45","tech","Engenharia de Software","Médio","O que faz uma API (Application Programming Interface)?","Define regras e contratos para que dois softwares se comuniquem entre si","Limpa fisicamente a poeira das ventoinhas do PC","Impede a instalação de qualquer sistema operacional","Converte energia alternada em corrente contínua","APIs permitem integrar sistemas como mapas, pagamentos e login sem expor a implementação interna."],
  ["tech-46","tech","Computação em Nuvem","Médio","Qual vantagem caracteriza os contêineres (como Docker) no desenvolvimento de software?","Empacotar o app com suas dependências para rodar de forma consistente em qualquer ambiente","Substituir totalmente a necessidade de código-fonte","Eliminar o uso de processador durante a execução","Aumentar automaticamente o tamanho da tela do usuário","Contêineres compartilham o kernel do host, sendo mais leves e rápidos de iniciar que máquinas virtuais completas."],
  ["tech-47","tech","Sistemas Operacionais","Médio","Qual comando de terminal Linux/macOS lista arquivos e pastas do diretório atual?","ls","mkdir","rm","ping","O comando ls exibe o conteúdo da pasta; mkdir cria diretórios, rm remove e ping testa conectividade."],
  ["tech-48","tech","Banco de Dados","Médio","Qual característica é associada a bancos de dados NoSQL orientados a documentos (como MongoDB)?","Armazenar registros flexíveis em estruturas semelhantes a JSON","Exigir obrigatoriamente tabelas fixas com chave estrangeira","Permitir apenas números inteiros de até 4 dígitos","Funcionar somente sem energia elétrica","Bancos NoSQL favorecem flexibilidade de esquema e escalabilidade horizontal em certos cenários."],
  ["tech-49","tech","Segurança Digital","Médio","Por que usar a mesma senha em vários sites diferentes é considerado arriscado?","Se um site vazar, invasores podem testar a credencial em todas as outras contas","Porque senhas repetidas diminuem a velocidade do Wi-Fi","Porque o navegador bloqueia sites com senhas parecidas","Porque a memória do celular acaba mais rápido","Esse ataque é chamado de credential stuffing; gerenciadores de senhas ajudam a manter senhas únicas."],
  ["tech-50","tech","Engenharia de Software","Médio","O que é um Pull Request (ou Merge Request) em plataformas como GitHub e GitLab?","Uma proposta para revisar e integrar alterações de um branch ao branch principal","Um pedido de compra de hardware novo para o servidor","Um comando que apaga todo o histórico do projeto","Uma atualização automática de firmware do roteador","O Pull Request centraliza revisão de código, discussões técnicas e execução de testes automáticos."],
  ["tech-51","tech","Desenvolvimento Web","Médio","Qual código de status HTTP indica erro interno inesperado no servidor?","500","201","304","401","Códigos 5xx indicam falhas do lado do servidor; 4xx apontam erros da requisição do cliente."],
  ["tech-52","tech","Segurança Digital","Médio","O que caracteriza um ataque de negação de serviço distribuído (DDoS)?","Sobrecarga de um servidor por múltiplas origens para torná-lo indisponível","Recuperação automática de backups antigos","Instalação autorizada de certificados TLS","Compactação de bancos de dados em horário comercial","Ataques DDoS esgotam banda ou processamento; CDNs e filtros de tráfego ajudam a mitigá-los."],
  ["tech-53","tech","Hardware","Médio","Qual função tem a memória cache (L1, L2, L3) dentro do processador?","Armazenar dados muito acessados perto dos núcleos para acelerar a execução","Guardar o sistema operacional permanentemente mesmo sem energia","Conectar o computador diretamente à televisão","Resfriar a placa de vídeo durante jogos","Por ser ultrarrápida e integrada à CPU, a cache reduz a espera pelo acesso à memória RAM."],
  ["tech-54","tech","Inteligência Artificial","Médio","Em processamento de linguagem natural, o que é um \"token\"?","Uma unidade menor de texto (palavra, sílaba ou símbolo) processada pelo modelo","Um cabo óptico conectado ao monitor","Uma imagem salva em baixa resolução","Uma regra de firewall de rede doméstica","Modelos de linguagem dividem frases em tokens numéricos para calcular probabilidades e gerar respostas."],
  ["tech-55","tech","Redes e Protocolos","Difícil","Quantos bits possui um endereço IPv6?","128 bits","32 bits","64 bits","256 bits","Enquanto o IPv4 usa 32 bits (~4,3 bilhões de endereços), o IPv6 usa 128 bits para atender ao crescimento da internet."],
  ["tech-56","tech","Banco de Dados","Difícil","Na sigla ACID para transações em bancos de dados relacionais, a letra \"A\" representa:","Atomicidade (tudo acontece ou nada é aplicado)","Aceleração automática de rede","Abertura pública sem senha","Arquivamento em nuvem externa","Atomicidade garante que operações em uma transação (como transferir saldo) não fiquem pela metade."],
  ["tech-57","tech","Algoritmos","Difícil","Qual estrutura de dados segue rigorosamente a regra FIFO (primeiro a entrar, primeiro a sair)?","Fila (Queue)","Pilha (Stack)","Heap máximo","Tabela hash","Filas são ideais para processamento de pedidos, impressões e mensagens em ordem de chegada."],
  ["tech-58","tech","Segurança Digital","Difícil","Qual é a função do \"salt\" ao armazenar hashes de senhas em um servidor?","Adicionar um valor aleatório único por usuário para impedir ataques com tabelas pré-computadas","Diminuir o tamanho da senha para 4 caracteres","Salvar a senha em texto simples para facilitar o suporte","Desativar a expiração das sessões de login","Mesmo que dois usuários escolham a mesma senha, o salt garante hashes completamente diferentes."],
  ["tech-59","tech","Computação em Nuvem","Difícil","Qual serviço distribui requisições entre vários servidores para evitar sobrecarga de um único nó?","Load Balancer (balanceador de carga)","Compilador estático","Editor de texto","Driver de impressora","Balanceadores aumentam disponibilidade e desempenho ao redirecionar tráfego para servidores saudáveis."],
  ["tech-60","tech","Engenharia de Software","Difícil","Na prática de CI/CD, o que significa integração contínua (CI)?","Mesclar código com frequência executando build e testes automatizados a cada alteração","Reescrever todo o sistema do zero a cada mês","Trabalhar sem controle de versão em computadores isolados","Publicar mudanças em produção sem qualquer teste","CI detecta regressões rapidamente, reduzindo o custo e o risco de integrar funcionalidades."],
  ["tech-61","tech","Desenvolvimento Web","Difícil","O que controla a política CORS (Cross-Origin Resource Sharing) nos navegadores?","Permissões para um site acessar recursos de outro domínio/origem via requisições web","O tamanho máximo de pixels de um monitor OLED","O volume do áudio dos vídeos reproduzidos no computador","A ordem alfabética dos favoritos do usuário","O CORS é uma proteção do navegador configurada pelos cabeçalhos HTTP enviados pelo servidor."],
  ["tech-62","tech","Algoritmos","Difícil","Qual é a complexidade média de tempo de busca por chave em uma tabela hash bem dimensionada?","O(1)","O(n²)","O(n log n)","O(2ⁿ)","Funções hash convertem a chave diretamente em um índice de acesso, permitindo buscas em tempo constante na média."],
  ["tech-63","tech","Redes e Protocolos","Difícil","Qual rede global de servidores aproxima conteúdo estático do usuário final para reduzir latência?","CDN (Content Delivery Network)","BIOS","IDE","RAID","CDNs armazenam cópias em cache em pontos de presença distribuídos pelo mundo."],
  ["tech-64","tech","Segurança Digital","Difícil","O princípio do menor privilégio em segurança da informação determina que:","Cada usuário ou sistema receba apenas as permissões mínimas necessárias para sua tarefa","Todos os funcionários tenham acesso irrestrito de administrador","Senhas sejam anotadas em locais públicos para emergências","Sistemas críticos nunca registrem logs de acesso","Limitar privilégios reduz drasticamente o estrago caso uma conta ou serviço seja comprometido."],
  ["geral-01","geral","Literatura Brasileira","Fácil","Quem escreveu o romance \"Dom Casmurro\", clássico do Realismo brasileiro?","Machado de Assis","José de Alencar","Graciliano Ramos","Clarice Lispector","Publicado em 1899, \"Dom Casmurro\" narra as memórias de Bentinho e sua dúvida sobre a traição de Capitu."],
  ["geral-02","geral","História do Brasil","Fácil","Em que ano foi proclamada a República no Brasil?","1889","1822","1888","1930","Em 15 de novembro de 1889, liderada pelo Marechal Deodoro da Fonseca, encerrou-se o período monárquico brasileiro."],
  ["geral-03","geral","Geografia do Brasil","Fácil","Qual é o maior bioma brasileiro em extensão territorial?","Amazônia","Cerrado","Mata Atlântica","Caatinga","A Amazônia cobre cerca de metade do território nacional e abriga a maior biodiversidade de floresta tropical do planeta."],
  ["geral-04","geral","Constituição e Cidadania","Fácil","A Constituição Federal de 1988 ficou historicamente conhecida como:","Constituição Cidadã","Constituição Polaca","Constituição Imperial","Constituição da República Velha","O apelido dado por Ulysses Guimarães destaca a ampliação dos direitos civis, políticos e sociais após o regime militar."],
  ["geral-05","geral","Artes e Cultura","Fácil","Qual movimento artístico protagonizou a Semana de Arte Moderna de 1922, em São Paulo?","Modernismo","Barroco","Romantismo","Parnasianismo","A Semana de 1922 propôs renovar a arte e a literatura brasileiras, rompendo com padrões acadêmicos tradicionais."],
  ["geral-06","geral","História Mundial","Fácil","A Primeira Revolução Industrial teve início em qual país, no século XVIII?","Inglaterra","França","Estados Unidos","Alemanha","A disponibilidade de carvão, ferro, capitais acumulados e mão de obra impulsionou a mecanização têxtil e o uso do vapor na Inglaterra."],
  ["geral-07","geral","Geografia Mundial","Médio","Qual é a capital da Austrália?","Camberra","Sydney","Melbourne","Perth","Camberra foi planejada no início do século XX como solução neutra para a rivalidade entre Sydney e Melbourne."],
  ["geral-08","geral","Filosofia Política","Médio","Quem sistematizou a separação entre os poderes Executivo, Legislativo e Judiciário em \"O Espírito das Leis\"?","Montesquieu","Jean-Jacques Rousseau","Nicolau Maquiavel","Thomas Hobbes","O filósofo iluminista propôs que o poder deve frear o próprio poder para evitar o absolutismo."],
  ["geral-09","geral","Geografia do Brasil","Médio","Qual bioma brasileiro é exclusivamente encontrado em território nacional?","Caatinga","Pampa","Pantanal","Cerrado","A Caatinga é o único bioma exclusivamente brasileiro, adaptado ao clima semiárido do Nordeste."],
  ["geral-10","geral","História do Brasil","Médio","A Lei Áurea, assinada em 13 de maio de 1888, teve como consequência imediata:","A abolição formal da escravidão no Brasil, sem políticas de inclusão social","A reforma agrária imediata para ex-escravizados","O início do Estado Novo sob liderança de Getúlio Vargas","A transferência da capital federal para Brasília","Apesar de encerrar legalmente a escravidão, a lei não garantiu moradia, renda, terra ou educação à população liberta."],
  ["geral-11","geral","Geografia do Brasil","Médio","O fenômeno da ilha de calor urbana ocorre principalmente devido a:","Concreto, asfalto, menor arborização e retenção térmica nas cidades","Proximidade exclusiva com grandes geleiras","Ausência total de radiação solar nos centros urbanos","Aumento excessivo de áreas de floresta nativa no centro","Superfícies impermeáveis absorvem e irradiam calor, elevando a temperatura das áreas centrais em relação à periferia rural."],
  ["geral-12","geral","Literatura Brasileira","Médio","Em \"Vidas Secas\", Graciliano Ramos retrata principalmente:","A sobrevivência e o deslocamento de uma família sertaneja diante da seca","As festas aristocráticas da corte do Rio de Janeiro","A colonização de ilhas no Oceano Pacífico","O cotidiano de operários em Londres no século XIX","Obra central do Regionalismo de 1930, acompanha Fabiano, Sinhá Vitória, os filhos e a cadela Baleia."],
  ["geral-13","geral","História Mundial","Médio","Qual evento de 1789 é considerado o marco simbólico de início da Revolução Francesa?","A Queda da Bastilha","O Tratado de Versalhes","A Batalha de Waterloo","A Conferência de Yalta","A tomada da prisão-fortaleza da Bastilha, em 14 de julho de 1789, simbolizou a reação popular contra o Antigo Regime."],
  ["geral-14","geral","Geografia Mundial","Médio","Qual é a principal finalidade da ONU, fundada em 1945 após a Segunda Guerra Mundial?","Promover paz, segurança internacional, direitos humanos e cooperação entre nações","Controlar moedas nacionais e substituir todos os parlamentos","Unificar o idioma oficial de todos os países membros","Administrar diretamente o comércio interno de cada cidade","Criada para evitar novos conflitos globais, a ONU atua em diplomacia, ajuda humanitária e desenvolvimento sustentável."],
  ["geral-15","geral","História do Brasil","Médio","Qual medida trabalhista de 1943 consolidou direitos como salário mínimo, férias e carteira assinada no Brasil?","CLT (Consolidação das Leis do Trabalho)","Plano Real","Ato Institucional nº 5","Lei de Terras","Promulgada durante o governo de Getúlio Vargas, a CLT reuniu e organizou a legislação trabalhista do país."],
  ["geral-16","geral","Astronomia e Ciências","Fácil","Qual planeta do Sistema Solar é conhecido por possuir o sistema de anéis mais visível da Terra?","Saturno","Marte","Mercúrio","Vênus","Embora outros gigantes gasosos tenham anéis tênues, os de Saturno são formados por bilhões de fragmentos brilhantes de gelo e rocha."],
  ["geral-17","geral","Geografia do Brasil","Fácil","Em qual região brasileira localiza-se a maior parte do bioma Cerrado?","Centro-Oeste","Sul","Norte","Litoral do Nordeste","Reconhecido como a savana mais biodiversa do mundo, o Cerrado atua como berço das nascentes de várias bacias hidrográficas brasileiras."],
  ["geral-18","geral","Sociologia","Difícil","Para o sociólogo Émile Durkheim, o objeto de estudo central da Sociologia é:","O fato social, caracterizado por coercitividade, exterioridade e generalidade","A luta de classes como motor único da história","A ação individual estritamente subjetiva sem influência coletiva","Os instintos biológicos herdados geneticamente","Durkheim analisou regras, costumes e instituições que existem fora do indivíduo e moldam o comportamento em sociedade."],
  ["geral-19","geral","Sociologia","Difícil","Na obra \"A Ética Protestante e o Espírito do Capitalismo\", Max Weber destaca:","A influência de valores culturais e religiosos na formação de condutas econômicas","Que fatores culturais nunca se relacionam com a economia","A defesa da extinção completa do comércio internacional","O retorno ao sistema feudal europeu medieval","Weber propôs que a disciplina, o trabalho metódico e a poupança favoreceram o desenvolvimento do capitalismo moderno."],
  ["geral-20","geral","História Mundial","Médio","O período conhecido como Guerra Fria caracterizou-se por:","Disputa geopolítica, ideológica e tecnológica entre EUA e URSS sem confronto direto","Guerra nuclear total envolvendo toda a América do Sul","Aliança militar permanente entre Estados Unidos e União Soviética","Abandono da corrida espacial pelas grandes potências","De 1947 a 1991, as duas superpotências disputaram zonas de influência por meio de corridas armamentista e espacial."],
  ["geral-21","geral","Geografia Econômica","Médio","Qual bloco econômico reúne Brasil, Argentina, Uruguai e Paraguai como membros fundadores?","Mercosul","União Europeia","NAFTA","ASEAN","Instituído pelo Tratado de Assunção (1991), o Mercosul visa facilitar a circulação de bens, serviços e fatores produtivos."],
  ["geral-22","geral","Filosofia","Difícil","No pensamento de Immanuel Kant, o imperativo categórico orienta a agir de modo que:","A máxima da sua ação possa tornar-se uma lei universal","Cada pessoa busque apenas o próprio lucro imediato","As regras morais mudem conforme a vontade do governante","O conhecimento dependa apenas de tradições antigas","Kant fundamentou a ética no dever racional e no tratamento das pessoas sempre como fins em si mesmas."],
  ["geral-23","geral","História do Brasil","Médio","O que determinava o Tratado de Tordesilhas, assinado em 1494?","A divisão das terras recém-descobertas entre Portugal e Espanha","A abertura dos portos brasileiros a todas as nações amigas","O fim da Guerra do Paraguai na bacia do Prata","A independência das colônias inglesas na América do Norte","Uma linha imaginária a 370 léguas a oeste de Cabo Verde separava as áreas de exploração das duas coroas ibéricas."],
  ["geral-24","geral","Meio Ambiente","Fácil","Qual gás é o principal responsável pela intensificação recente do efeito estufa de origem humana?","Dióxido de carbono (CO₂)","Oxigênio (O₂)","Nitrogênio (N₂)","Hélio (He)","A queima de combustíveis fósseis e o desmatamento elevam a concentração de CO₂, retendo mais calor na atmosfera."],
  ["geral-25","geral","História do Brasil","Difícil","O Plano Real (1994) teve como objetivo principal:","Controlar a hiperinflação brasileira e estabilizar o poder de compra da moeda","Estatizar todos os bancos privados do país","Eliminar as eleições diretas para cargos executivos","Substituir o português pelo espanhol no comércio externo","Com a criação da Unidade Real de Valor (URV), o plano reduziu a inflação crônica que corroía os salários."],
  ["geral-26","geral","Literatura Brasileira","Difícil","Qual obra de Euclides da Cunha analisa o ambiente, o sertanejo e a Guerra de Canudos?","Os Sertões","O Cortiço","Memórias Póstumas de Brás Cubas","Grande Sertão: Veredas","Publicada em 1902, a obra divide-se em \"A Terra\", \"O Homem\" e \"A Luta\", sendo marco do Pré-Modernismo."],
  ["geral-27","geral","Geografia Mundial","Médio","Qual fenômeno natural corresponde ao aquecimento anormal das águas do Oceano Pacífico Equatorial?","El Niño","La Niña","Monções de inverno","Inversão térmica","O El Niño altera regimes de chuva em escala global, provocando estiagem no Norte/Nordeste e chuvas intensas no Sul do Brasil."],
  ["geral-28","geral","Atualidades e Direitos","Fácil","O que significa a sigla ODS na agenda global da ONU para 2030?","Objetivos de Desenvolvimento Sustentável","Organizações de Defesa Sanitária","Ordem de Distribuição Solar","Operações Digitais de Segurança","São 17 metas globais que incluem erradicação da pobreza, educação de qualidade, ação climática e redução das desigualdades."],
  ["geral-29","geral","História Mundial","Difícil","A Queda do Muro de Berlim, em novembro de 1989, simbolizou:","O declínio do bloco soviético e o fim iminente da Guerra Fria","O início da Primeira Guerra Mundial na Europa Oriental","A separação definitiva da União Europeia","A independência do Brasil em relação a Portugal","O evento abriu caminho para a reunificação da Alemanha em 1990 e redefiniu a geopolítica mundial."],
  ["geral-30","geral","Geografia do Brasil","Médio","A Transposição do Rio São Francisco tem como finalidade central:","Levar água para regiões sujeitas à estiagem prolongada no semiárido nordestino","Impedir a navegação fluvial no interior de Minas Gerais","Drenar totalmente o Pantanal mato-grossense","Conectar diretamente a Amazônia ao litoral do Rio Grande do Sul","Os canais levam parte da vazão do rio para bacias intermitentes em estados do Nordeste."],
  ["geral-31","geral","Educação e Cidadania","Médio","Qual educador brasileiro é mundialmente reconhecido pela \"Pedagogia do Oprimido\"?","Paulo Freire","Darcy Ribeiro","Anísio Teixeira","Florestan Fernandes","Paulo Freire defendeu a educação crítica e dialógica baseada na realidade do estudante, em oposição à chamada educação bancária."],
  ["geral-32","geral","Geografia Física","Fácil","As placas tectônicas se movem sobre qual camada semiplástica do interior da Terra?","Astenosfera (parte do manto superior)","Troposfera","Hidrosfera","Ionosfera","Correntes de convecção no manto impulsionam as placas, gerando terremotos, vulcões e cadeias montanhosas."],
  ["geral-33","geral","Geografia do Brasil","Fácil","Qual é o rio mais extenso e volumoso que atravessa o norte do Brasil?","Rio Amazonas","Rio Paraná","Rio Tocantins","Rio Paraguai","A bacia Amazônica é a maior do planeta em volume de água e biodiversidade aquática."],
  ["geral-34","geral","Geografia Mundial","Fácil","Qual é o maior oceano da Terra em extensão superficial?","Oceano Pacífico","Oceano Atlântico","Oceano Índico","Oceano Ártico","O Pacífico cobre cerca de um terço da superfície do planeta, superando a área de todos os continentes somados."],
  ["geral-35","geral","História do Brasil","Fácil","Em que cidade foi inaugurada a atual capital federal do Brasil, em 1960?","Brasília","Salvador","Belo Horizonte","Curitiba","Projetada por Lúcio Costa e Oscar Niemeyer no governo Juscelino Kubitschek, Brasília substituiu o Rio de Janeiro."],
  ["geral-36","geral","Artes e Cultura","Fácil","Qual pintor renascentista é autor da obra mundialmente famosa \"Mona Lisa\"?","Leonardo da Vinci","Pablo Picasso","Vincent van Gogh","Salvador Dalí","Exposta no Museu do Louvre, em Paris, a obra destaca-se pelo uso da técnica do sfumato."],
  ["geral-37","geral","Geografia Mundial","Fácil","Em qual continente está localizado o Egito?","África (com pequena porção na Ásia)","América do Sul","Oceania","Antártida","O Egito fica no nordeste da África, e a Península do Sinai estende-se ao sudoeste asiático."],
  ["geral-38","geral","Ciências Gerais","Fácil","Qual é o elemento químico representado pelo símbolo \"Au\"?","Ouro","Prata","Alumínio","Cobre","O símbolo Au vem do latim \"aurum\", que significa brilhante ou amanhecer."],
  ["geral-39","geral","História do Brasil","Fácil","Em que data é celebrada oficialmente a Independência do Brasil?","7 de setembro de 1822","15 de novembro de 1889","22 de abril de 1500","13 de maio de 1888","O rompimento político com Portugal marcou o início do período imperial brasileiro."],
  ["geral-40","geral","Astronomia e Ciências","Fácil","Qual planeta do Sistema Solar é apelidado de \"Planeta Vermelho\"?","Marte","Júpiter","Netuno","Vênus","A cor avermelhada de Marte é causada pela grande presença de óxido de ferro (ferrugem) em sua superfície."],
  ["geral-41","geral","Geografia do Brasil","Médio","Qual estado brasileiro tem como capital a cidade de Manaus?","Amazonas","Pará","Acre","Roraima","Localizada às margens do Rio Negro, próximo ao encontro com o Solimões, Manaus é o principal polo urbano da Amazônia Ocidental."],
  ["geral-42","geral","Geografia do Brasil","Médio","O Pantanal é internacionalmente reconhecido por ser:","A maior planície alagável tropical do mundo","Um deserto árido de dunas móveis","A maior cadeia vulcânica da América Latina","Uma região exclusivamente polar","Situado sobretudo em Mato Grosso e Mato Grosso do Sul, alterna períodos de cheias e vazantes que sustentam rica fauna."],
  ["geral-43","geral","Literatura Brasileira","Médio","Quem escreveu o romance modernista \"Grande Sertão: Veredas\"?","João Guimarães Rosa","Jorge Amado","Cecília Meireles","Monteiro Lobato","Publicada em 1956, a obra narra a trajetória do jagunço Riobaldo e inventa expressões poéticas marcantes."],
  ["geral-44","geral","Literatura Brasileira","Médio","Qual obra de Aluísio Azevedo é considerada o maior símbolo do Naturalismo no Brasil?","O Cortiço","Iracema","A Hora da Estrela","Auto da Compadecida","Lançado em 1890, \"O Cortiço\" analisa como o meio social e as condições de vida influenciam o comportamento humano."],
  ["geral-45","geral","História Mundial","Médio","Em que ano chegou ao fim a Segunda Guerra Mundial?","1945","1918","1939","1961","O conflito durou de 1939 a 1945, culminando na criação da ONU para promover cooperação internacional."],
  ["geral-46","geral","História Mundial","Médio","O movimento cultural e científico europeu dos séculos XV e XVI que valorizou a razão e a Antiguidade clássica foi o:","Renascimento","Feudalismo","Mercantilismo tardio","Positivismo","O Renascimento estimulou avanços nas artes, anatomia, astronomia e arquitetura."],
  ["geral-47","geral","História Mundial","Médio","Qual civilização antiga ergueu a cidade de Machu Picchu, nos Andes peruanos?","Inca","Egípcia","Romana","Mesopotâmica","Construída no século XV em altitude elevada, Machu Picchu é um dos maiores patrimônios arqueológicos das Américas."],
  ["geral-48","geral","Geografia Mundial","Médio","Qual cordilheira atravessa a costa oeste da América do Sul, sendo a mais extensa emersa do planeta?","Cordilheira dos Andes","Himalaia","Alpes","Montanhas Rochosas","Formada pelo encontro das placas de Nazca e Sul-Americana, estende-se por sete países."],
  ["geral-49","geral","Geografia Mundial","Médio","Qual é o maior deserto quente do mundo?","Deserto do Saara","Deserto do Atacama","Deserto da Arábia","Deserto de Gobi","O Saara ocupa grande parte do norte da África, abrangendo mais de 9 milhões de km²."],
  ["geral-50","geral","Filosofia","Médio","Qual filósofo grego da Antiguidade escreveu \"A República\" e apresentou o Mito da Caverna?","Platão","Sócrates","Heráclito","Epicuro","A alegoria da caverna reflete sobre a passagem da aparência (opinião) ao conhecimento verdadeiro."],
  ["geral-51","geral","História do Brasil","Médio","A Inconfidência Mineira (1789) teve como uma de suas motivações centrais:","A insatisfação com a pesada cobrança de impostos sobre o ouro, como a derrama","A construção da rodovia Transamazônica","A criação da moeda Real no século XX","A defesa da unificação da Europa Ocidental","Inspirado por ideias iluministas, o movimento propunha a independência da capitania de Minas Gerais."],
  ["geral-52","geral","Meio Ambiente","Médio","Qual fonte de energia elétrica é classificada como renovável e predomina na matriz brasileira?","Hidrelétrica","Carvão mineral","Óleo diesel","Gás natural fóssil","Aliada à crescente expansão solar e eólica, a energia hidráulica torna a matriz elétrica brasileira majoritariamente renovável."],
  ["geral-53","geral","Artes e Cultura","Médio","Quem pintou o mural \"Abaporu\", peça icônica do movimento antropofágico brasileiro?","Tarsila do Amaral","Candido Portinari","Di Cavalcanti","Aleijadinho","Criado em 1928, \"Abaporu\" inspirou o Manifesto Antropófago de Oswald de Andrade."],
  ["geral-54","geral","Geografia Econômica","Médio","O que significa a sigla PIB na economia de um país?","Produto Interno Bruto","Plano Internacional de Bancos","Potencial Industrial Brasileiro","Proporção de Investimento Básico","O PIB mede a soma de todos os bens e serviços finais produzidos em um país durante determinado período."],
  ["geral-55","geral","Ciências Gerais","Médio","Qual processo realizado pelas plantas transforma luz solar, água e CO₂ em glicose e oxigênio?","Fotossíntese","Fermentação","Sublimação","Osmose reversa","Realizada nos cloroplastos, a fotossíntese sustenta grande parte das cadeias alimentares terrestres."],
  ["geral-56","geral","Direitos Humanos","Médio","Em que ano a Assembleia Geral da ONU adotou a Declaração Universal dos Direitos Humanos?","1948","1914","1968","1989","Elaborada após as violações da Segunda Guerra Mundial, estabelece direitos básicos comuns a todos os seres humanos."],
  ["geral-57","geral","História Mundial","Difícil","O Tratado de Versalhes (1919) encerrou formalmente qual conflito?","A Primeira Guerra Mundial","A Guerra Fria","A Guerra dos Cem Anos","A Revolução Russa","As duras sanções impostas à Alemanha pelo tratado contribuíram para a instabilidade política europeia nas décadas seguintes."],
  ["geral-58","geral","Sociologia","Difícil","Na análise de Karl Marx, o conceito de \"mais-valia\" refere-se a:","O valor excedente produzido pelo trabalhador que não é pago na forma de salário","Um imposto exclusivo sobre exportação agrícola","O desconto dado em compras à vista no varejo","A taxa de juros fixada pelo banco central","A mais-valia ocupa papel central na explicação marxista sobre a acumulação de capital."],
  ["geral-59","geral","Filosofia","Difícil","Quem formulou a célebre frase \"Penso, logo existo\" no Discurso do Método?","René Descartes","John Locke","Aristóteles","Friedrich Nietzsche","Descartes usou a dúvida metódica para buscar um ponto de partida indubitável do conhecimento racional."],
  ["geral-60","geral","Geografia Física","Difícil","Qual fenômeno define a linha imaginária onde os dias e as noites têm duração praticamente igual no mundo todo?","Equinócio","Solstício de verão","Periélio","Eclipse lunar","Os equinócios ocorrem em março e setembro, marcando o início da primavera e do outono."],
  ["geral-61","geral","História do Brasil","Difícil","A Era Vargas (1930–1945) encerrou o período conhecido como:","República Velha (ou Primeira República)","Segundo Reinado","Regime Militar","Período Pré-Colonial","A Revolução de 1930 pôs fim à chamada política do café com leite."],
  ["geral-62","geral","Literatura Brasileira","Difícil","Qual autora brasileira publicou \"A Hora da Estrela\", narrando a vida da jovem nordestina Macabéa?","Clarice Lispector","Rachel de Queiroz","Lygia Fagundes Telles","Adélia Prado","Último romance publicado em vida por Clarice (1977), une reflexão existencial e crítica social."],
  ["geral-63","geral","Geografia Mundial","Difícil","Qual estreito marítimo separa a Europa da África, conectando o Oceano Atlântico ao Mar Mediterrâneo?","Estreito de Gibraltar","Estreito de Bering","Canal de Suez","Estreito de Ormuz","Localizado entre o sul da Espanha e o norte do Marrocos, tem cerca de 14 km em seu ponto mais estreito."],
  ["geral-64","geral","Atualidades e Ciência","Difícil","O Acordo de Paris (2015) tem como principal meta climática:","Limitar o aumento da temperatura média global bem abaixo de 2 °C acima dos níveis pré-industriais","Interromper completamente a pesquisa espacial até 2030","Dobrar o uso global de carvão mineral","Substituir os oceanos por reservatórios artificiais","Os países signatários apresentam metas periódicas de redução de emissões de gases de efeito estufa."],
  ["mat-01","mat","Aritmética","Fácil","Qual é o valor de 2³ + 3²?","17","13","15","19","Calculando as potências: 2³ = 8 e 3² = 9. Somando os resultados: 8 + 9 = 17."],
  ["mat-02","mat","Porcentagem","Fácil","Se 20% de um número é igual a 30, qual é esse número?","150","120","180","600","Escrevendo em equação: 0,20 · x = 30. Logo, x = 30 ÷ 0,20 = 150."],
  ["mat-03","mat","Estatística","Fácil","Qual é a média aritmética dos valores 4, 8, 6 e 10?","7","6","8","28","Somamos os quatro valores (4 + 8 + 6 + 10 = 28) e dividimos por 4: 28 ÷ 4 = 7."],
  ["mat-04","mat","Geometria Plana","Fácil","Qual é a área de um círculo de raio 3 cm? (Considere π = 3,14)","28,26 cm²","18,84 cm²","9,42 cm²","56,52 cm²","Usando A = π · r²: A = 3,14 · 3² = 3,14 · 9 = 28,26 cm²."],
  ["mat-05","mat","Álgebra","Fácil","Qual é a solução da equação 2x + 6 = 20?","x = 7","x = 13","x = 10","x = 8","Subtraindo 6 dos dois lados: 2x = 14. Dividindo por 2: x = 7."],
  ["mat-06","mat","Combinatória","Médio","Quantos anagramas distintos podem ser formados com a palavra AMOR?","24","12","16","48","Como as 4 letras são distintas, calculamos 4! = 4 · 3 · 2 · 1 = 24 anagramas."],
  ["mat-07","mat","Matemática Financeira","Fácil","No regime de juros simples, R$ 1.000 aplicados a 2% ao mês durante 5 meses rendem:","R$ 100,00","R$ 110,41","R$ 20,00","R$ 1.100,00","Pela fórmula J = C · i · t: J = 1.000 · 0,02 · 5 = R$ 100,00."],
  ["mat-08","mat","Probabilidade","Fácil","Qual é a probabilidade de obter uma face par ao lançar um dado honesto de 6 faces?","1/2","1/3","1/6","2/3","Há 3 faces pares (2, 4 e 6) entre 6 resultados possíveis: 3/6 = 1/2 (50%)."],
  ["mat-09","mat","Porcentagem","Médio","Dois descontos sucessivos de 10% sobre um produto equivalem a um único desconto de:","19%","20%","18%","21%","O fator multiplicativo é 0,9 · 0,9 = 0,81, ou seja, 81% do preço original — desconto total de 19%."],
  ["mat-10","mat","Estatística","Fácil","Qual é a mediana do conjunto de números: 12, 3, 9, 5, 7?","7","9","5","7,2","Ordenando os dados em ordem crescente (3, 5, 7, 9, 12), o termo central é 7."],
  ["mat-11","mat","Geometria Plana","Fácil","Um triângulo retângulo tem catetos de 6 cm e 8 cm. Quanto mede a hipotenusa?","10 cm","12 cm","14 cm","9 cm","Pelo Teorema de Pitágoras: h² = 6² + 8² = 36 + 64 = 100, logo h = √100 = 10 cm."],
  ["mat-12","mat","Logaritmos","Médio","Qual é o valor de log₂(32)?","5","4","6","16","O logaritmo pergunta a que expoente devemos elevar 2 para obter 32. Como 2⁵ = 32, a resposta é 5."],
  ["mat-13","mat","Geometria Plana","Médio","Qual é a soma dos ângulos internos de um pentágono convexo?","540°","360°","720°","450°","Usando S = (n − 2) · 180° com n = 5: S = 3 · 180° = 540°."],
  ["mat-14","mat","Matemática Financeira","Médio","R$ 1.000 aplicados a juros compostos de 10% ao ano por 2 anos geram qual montante?","R$ 1.210,00","R$ 1.200,00","R$ 1.110,00","R$ 1.220,00","Em juros compostos, M = C · (1 + i)ᵗ = 1.000 · (1,1)² = 1.000 · 1,21 = R$ 1.210,00."],
  ["mat-15","mat","Progressões","Médio","Em uma Progressão Aritmética (PA) com primeiro termo a₁ = 4 e razão r = 3, qual é o 10º termo?","31","34","27","30","Pela fórmula aₙ = a₁ + (n − 1) · r: a₁₀ = 4 + 9 · 3 = 4 + 27 = 31."],
  ["mat-16","mat","Combinatória","Médio","De quantas maneiras diferentes podemos escolher uma comissão de 2 pessoas entre 5 candidatos?","10","20","25","12","A ordem não importa, então é uma combinação: C(5,2) = (5 · 4) ÷ 2 = 10."],
  ["mat-17","mat","Geometria Espacial","Fácil","Qual é o volume de um cubo cuja aresta mede 4 cm?","64 cm³","16 cm³","48 cm³","96 cm³","O volume do cubo é a³. Logo, V = 4³ = 4 · 4 · 4 = 64 cm³."],
  ["mat-18","mat","Funções","Médio","Qual é a soma das raízes da equação quadrática x² − 7x + 12 = 0?","7","−7","12","5","Pelas relações de Girard, a soma das raízes é −b/a = −(−7)/1 = 7 (as raízes são 3 e 4)."],
  ["mat-19","mat","Razão e Proporção","Médio","Um veículo percorre 180 km em 2 horas e 30 minutos. Qual é sua velocidade média?","72 km/h","90 km/h","60 km/h","80 km/h","2 h 30 min equivalem a 2,5 h. Dividindo a distância pelo tempo: 180 ÷ 2,5 = 72 km/h."],
  ["mat-20","mat","Trigonometria","Médio","Qual é o valor da expressão sen(30°) + cos(60°)?","1","0,5","√3","1,5","Pelos ângulos notáveis, sen(30°) = 1/2 e cos(60°) = 1/2. Somando: 1/2 + 1/2 = 1."],
  ["mat-21","mat","Frações","Fácil","Qual é o resultado simplificado da multiplicação (3/4) × (8/9)?","2/3","11/13","3/2","6/12","Multiplicando numeradores e denominadores: 24/36. Dividindo ambos por 12: 2/3."],
  ["mat-22","mat","Regra de Três","Médio","Se 6 pedreiros concluem um muro em 12 dias, em quantos dias 9 pedreiros no mesmo ritmo o fariam?","8 dias","18 dias","9 dias","6 dias","As grandezas são inversamente proporcionais: 6 · 12 = 9 · x ⇒ x = 72 ÷ 9 = 8 dias."],
  ["mat-23","mat","Estatística","Fácil","Qual é a moda do conjunto de dados: 2, 5, 3, 5, 8, 5, 3, 9?","5","3","8","4,5","A moda é o valor mais frequente no conjunto. O número 5 aparece três vezes."],
  ["mat-24","mat","Escalas","Médio","Em um mapa com escala 1:50.000, uma distância de 4 cm corresponde, na realidade, a:","2 km","20 km","500 m","200 m","4 · 50.000 = 200.000 cm. Como 1 km = 100.000 cm, a distância real é de 2 km."],
  ["mat-25","mat","Progressões","Difícil","Em uma Progressão Geométrica (PG) com primeiro termo a₁ = 3 e razão q = 2, qual é o 5º termo?","48","24","96","32","Usando aₙ = a₁ · qⁿ⁻¹: a₅ = 3 · 2⁴ = 3 · 16 = 48."],
  ["mat-26","mat","Probabilidade","Médio","Ao lançar duas moedas honestas simultaneamente, qual é a probabilidade de sair exatamente uma cara?","1/2","1/4","3/4","1/3","Os casos possíveis são {CC, CK, KC, KK}. Em 2 dos 4 casos (CK e KC) sai exatamente uma cara: 2/4 = 1/2."],
  ["mat-27","mat","Combinatória","Difícil","Quantos anagramas distintos possui a palavra CASA?","12","24","6","16","Como a letra A se repete 2 vezes, usamos permutação com repetição: 4! ÷ 2! = 24 ÷ 2 = 12."],
  ["mat-28","mat","Geometria Plana","Fácil","Qual é a área de um triângulo com base de 10 m e altura de 6 m?","30 m²","60 m²","16 m²","40 m²","A área do triângulo é (base × altura) ÷ 2 = (10 · 6) ÷ 2 = 30 m²."],
  ["mat-29","mat","Funções","Fácil","Dada a função afim f(x) = 3x − 5, qual é o valor de f(4)?","7","17","12","2","Substituindo x por 4: f(4) = 3 · 4 − 5 = 12 − 5 = 7."],
  ["mat-30","mat","Porcentagem","Difícil","Um produto de R$ 200 sofreu aumento de 25% e, no mês seguinte, desconto de 20%. Qual é o preço final?","R$ 200,00","R$ 210,00","R$ 190,00","R$ 205,00","Após subir 25%: 200 · 1,25 = R$ 250. Após cair 20%: 250 · 0,80 = R$ 200,00."],
  ["mat-31","mat","Geometria Plana","Difícil","Quanto mede a diagonal de um quadrado de lado 5 cm?","5√2 cm","10 cm","5√3 cm","25 cm","A diagonal de um quadrado de lado L é sempre L√2. Para L = 5 cm, d = 5√2 cm."],
  ["mat-32","mat","Aritmética","Médio","Qual é o Máximo Divisor Comum (MDC) entre 24 e 36?","12","6","72","18","Os divisores de 24 são {1,2,3,4,6,8,12,24} e os de 36 são {1,2,3,4,6,9,12,18,36}; o maior comum é 12."],
  ["mat-33","mat","Radiciação","Fácil","Qual é o valor de √144 + √81?","21","19","23","15","Temos √144 = 12 e √81 = 9. Somando os dois valores: 12 + 9 = 21."],
  ["mat-34","mat","Porcentagem","Fácil","Quanto é 15% de 240?","36","24","42","30","10% de 240 é 24 e 5% é 12. Somando: 24 + 12 = 36."],
  ["mat-35","mat","Geometria Plana","Fácil","Qual é o perímetro de um retângulo de 9 cm de comprimento por 5 cm de largura?","28 cm","45 cm","14 cm","24 cm","O perímetro é a soma dos quatro lados: 2 · (9 + 5) = 2 · 14 = 28 cm."],
  ["mat-36","mat","Frações e Porcentagem","Fácil","A fração 3/5 equivale a qual porcentagem?","60%","35%","75%","50%","Dividindo 3 por 5 obtemos 0,60, que corresponde a 60%."],
  ["mat-37","mat","Aritmética","Fácil","Qual é o Mínimo Múltiplo Comum (MMC) entre 6 e 8?","24","12","48","16","Os múltiplos de 6 são {6,12,18,24,...} e os de 8 são {8,16,24,...}; o menor comum é 24."],
  ["mat-38","mat","Geometria Espacial","Médio","Qual é o volume de um cilindro com raio da base 2 cm e altura 5 cm? (Considere π = 3,14)","62,8 cm³","31,4 cm³","125,6 cm³","20 cm³","Usando V = π · r² · h: V = 3,14 · 4 · 5 = 62,8 cm³."],
  ["mat-39","mat","Álgebra","Fácil","Na equação x/4 = 12, qual é o valor de x?","48","3","16","36","Multiplicando os dois lados por 4: x = 12 · 4 = 48."],
  ["mat-40","mat","Geometria Plana","Médio","Quanto mede cada ângulo interno de um hexágono regular?","120°","108°","135°","90°","A soma interna é (6 − 2) · 180° = 720°. Dividindo por 6 lados iguais: 120°."],
  ["mat-41","mat","Funções","Médio","Qual é o produto das raízes da equação x² − 5x + 6 = 0?","6","5","−6","−5","Pelas relações de Girard, o produto das raízes é c/a = 6/1 = 6 (as raízes são 2 e 3)."],
  ["mat-42","mat","Potenciação","Fácil","Qual é o valor de 2⁶?","64","12","32","128","Multiplicando o 2 por ele mesmo 6 vezes: 2·2·2·2·2·2 = 64."],
  ["mat-43","mat","Frações","Fácil","Qual fração irredutível equivale ao número decimal 0,75?","3/4","7/5","2/3","1/4","0,75 = 75/100; simplificando numerador e denominador por 25, obtemos 3/4."],
  ["mat-44","mat","Trigonometria","Médio","Qual é o valor de sen(90°) + cos(0°)?","2","1","0","1,5","Como sen(90°) = 1 e cos(0°) = 1, a soma é 1 + 1 = 2."],
  ["mat-45","mat","Porcentagem","Médio","Dois aumentos sucessivos de 10% equivalem a um aumento único total de:","21%","20%","19%","22%","Multiplicando os fatores: 1,10 · 1,10 = 1,21, o que representa aumento de 21%."],
  ["mat-46","mat","Geometria Plana","Difícil","Quantas diagonais possui um hexágono convexo?","9","6","12","10","Usando d = n · (n − 3) ÷ 2 com n = 6: d = 6 · 3 ÷ 2 = 9 diagonais."],
  ["mat-47","mat","Logaritmos","Médio","Qual é o valor de log₁₀(1.000)?","3","10","2","4","Como 10³ = 1.000, o logaritmo na base 10 de 1.000 é igual a 3."],
  ["mat-48","mat","Combinatória","Médio","De quantas formas podemos escolher 2 frutas entre 4 opções diferentes (sem importar a ordem)?","6","12","8","16","Trata-se de uma combinação: C(4,2) = (4 · 3) ÷ 2 = 6."],
  ["mat-49","mat","Combinatória","Médio","De quantas maneiras podemos escolher presidente e vice entre 4 candidatos (a ordem importa)?","12","6","16","24","Como os cargos são distintos, usamos arranjo: A(4,2) = 4 · 3 = 12."],
  ["mat-50","mat","Frações","Fácil","Qual é o resultado da soma 1/2 + 1/3?","5/6","2/5","3/5","1/6","Com denominador comum 6: 3/6 + 2/6 = 5/6."],
  ["mat-51","mat","Geometria Plana","Fácil","Qual é sempre a soma dos ângulos internos de qualquer triângulo no plano euclidiano?","180°","360°","90°","270°","Independentemente das medidas dos lados, os três ângulos internos de um triângulo somam 180°."],
  ["mat-52","mat","Geometria Plana","Fácil","Um triângulo equilátero tem lado de 4 cm. Qual é seu perímetro?","12 cm","8 cm","16 cm","24 cm","O triângulo equilátero possui três lados iguais: 3 · 4 = 12 cm."],
  ["mat-53","mat","Medidas de Tempo","Fácil","Quantos minutos há em 1 hora e 45 minutos?","105 minutos","95 minutos","115 minutos","90 minutos","1 hora tem 60 minutos. Somando 45 minutos: 60 + 45 = 105 minutos."],
  ["mat-54","mat","Potenciação","Médio","Qual é o valor da expressão 4² − 2⁴?","0","8","4","−8","Temos 4² = 16 e 2⁴ = 16. Subtraindo: 16 − 16 = 0."],
  ["mat-55","mat","Probabilidade","Médio","Ao lançar um dado honesto de 6 faces, qual é a probabilidade de obter um número maior que 4?","1/3","1/2","1/6","2/3","Os casos favoráveis são {5, 6}, ou seja, 2 em 6: 2/6 = 1/3."],
  ["mat-56","mat","Estatística","Médio","Qual é a amplitude do conjunto {14, 7, 22, 9, 18}?","15","14","29","11","A amplitude é a diferença entre o maior e o menor valor: 22 − 7 = 15."],
  ["mat-57","mat","Geometria Plana","Médio","Qual é a área de um trapézio com base maior 10 cm, base menor 6 cm e altura 4 cm?","32 cm²","64 cm²","24 cm²","40 cm²","Usando A = (B + b) · h ÷ 2: A = (10 + 6) · 4 ÷ 2 = 32 cm²."],
  ["mat-58","mat","Funções","Médio","Dada a função quadrática f(x) = x² − 2x + 1, quanto vale f(3)?","4","6","2","10","Substituindo x = 3: f(3) = 9 − 6 + 1 = 4."],
  ["mat-59","mat","Combinatória","Médio","Qual é o valor de 5! (5 fatorial)?","120","60","24","25","5! = 5 · 4 · 3 · 2 · 1 = 120."],
  ["mat-60","mat","Álgebra","Fácil","Qual é a solução positiva da equação x² = 49?","7","14","6","9","Como 7 · 7 = 49, a raiz positiva é 7."],
  ["mat-61","mat","Unidades de Medida","Fácil","A quantos metros correspondem 3,5 km?","3.500 m","350 m","35.000 m","35 m","Como 1 km equivale a 1.000 m, multiplicamos 3,5 · 1.000 = 3.500 m."],
  ["mat-62","mat","Estatística","Difícil","Um aluno tirou 6 (peso 2) e 9 (peso 3). Qual é sua média ponderada?","7,8","7,5","8,1","7,2","Calculamos (6·2 + 9·3) ÷ (2 + 3) = (12 + 27) ÷ 5 = 39 ÷ 5 = 7,8."],
  ["mat-63","mat","Matemática Financeira","Médio","Em juros simples, R$ 500 aplicados a 4% ao mês por 3 meses rendem:","R$ 60,00","R$ 20,00","R$ 62,43","R$ 45,00","Pela fórmula J = C · i · t: J = 500 · 0,04 · 3 = R$ 60,00."],
  ["mat-64","mat","Geometria Espacial","Fácil","Qual é o volume de um paralelepípedo de dimensões 2 cm, 3 cm e 5 cm?","30 cm³","10 cm³","15 cm³","60 cm³","Multiplicando comprimento, largura e altura: 2 · 3 · 5 = 30 cm³."],
  ["saude-01","saude","Nutrição","Fácil","Qual vitamina é sintetizada na pele mediante exposição adequada à luz solar?","Vitamina D","Vitamina C","Vitamina B12","Vitamina K","A vitamina D é fundamental para a absorção de cálcio, fortalecimento ósseo e regulação imunológica."],
  ["saude-02","saude","Atividade Física","Fácil","Segundo a OMS, adultos devem praticar no mínimo quantos minutos semanais de atividade aeróbica moderada?","150 minutos","30 minutos","15 minutos","600 minutos","A recomendação oficial varia de 150 a 300 minutos por semana para reduzir riscos cardiovasculares e metabólicos."],
  ["saude-03","saude","Fisiologia","Fácil","Qual órgão é responsável pela produção do hormônio insulina?","Pâncreas","Fígado","Rim","Estômago","As células beta do pâncreas produzem insulina, que permite a entrada da glicose nas células."],
  ["saude-04","saude","Saúde Pública e SUS","Fácil","Qual trio representa os princípios doutrinários fundamentais do SUS?","Universalidade, integralidade e equidade","Atendimento exclusivo para trabalhadores registrados","Cobrança proporcional por cada consulta médica","Prioridade restrita apenas a maiores de 60 anos","O SUS garante saúde como direito de todos e dever do Estado, atendendo às necessidades de forma justa e completa."],
  ["saude-05","saude","Imunologia","Fácil","Quando grande parcela da população está vacinada e dificulta a circulação de um agente infeccioso, ocorre:","Imunidade coletiva (ou de rebanho)","Imunidade hormonal","Imunidade térmica","Tolerância alimentar","A alta cobertura vacinal protege indiretamente bebês e pessoas que não podem receber certas vacinas."],
  ["saude-06","saude","Cardiologia","Médio","Em adultos, valores de pressão arterial persistentemente iguais ou acima de quanto caracterizam hipertensão?","140/90 mmHg","120/80 mmHg","100/60 mmHg","180/120 mmHg","Valores em torno de 120/80 mmHg são considerados ótimos; o acompanhamento regular ajuda a detectar a hipertensão cedo."],
  ["saude-07","saude","Infectologia","Fácil","Qual mosquito é o principal transmissor da dengue, zika e chikungunya no Brasil?","Aedes aegypti","Anopheles","Culex","Lutzomyia","Eliminar recipientes com água parada interrompe o ciclo reprodutivo do Aedes aegypti."],
  ["saude-08","saude","Sono e Bem-estar","Fácil","Qual faixa diária de sono é recomendada para a maioria dos adultos?","7 a 9 horas","3 a 4 horas","11 a 13 horas","Apenas 5 horas","Dormir adequadamente consolida a memória, equilibra hormônios e fortalece o sistema imune."],
  ["saude-09","saude","Fisiologia","Médio","Qual tipo de célula sanguínea realiza principalmente o transporte de oxigênio?","Hemácias (glóbulos vermelhos)","Plaquetas","Linfócitos","Macrófagos","As hemácias contêm hemoglobina, proteína rica em ferro capaz de se ligar ao oxigênio nos pulmões."],
  ["saude-10","saude","Infectologia","Médio","Por que antibióticos não são indicados para tratar gripes e resfriados comuns?","Porque essas doenças são causadas por vírus, e antibióticos agem contra bactérias","Porque antibióticos só funcionam durante o inverno","Porque o estômago absorve vírus antes dos remédios","Porque apenas vitaminas curam infecções bacterianas graves","Usar antibióticos sem indicação seleciona bactérias resistentes e não acelera a recuperação de infecções virais."],
  ["saude-11","saude","Epidemiologia","Médio","Qual é a diferença entre epidemia e pandemia?","A pandemia é uma epidemia que se espalha por vários países e continentes","A epidemia só ocorre em áreas rurais","A pandemia afeta exclusivamente animais silvestres","São termos idênticos usados para doenças não transmissíveis","Endemia é ocorrência habitual em região; epidemia é aumento súbito local; pandemia tem alcance global."],
  ["saude-12","saude","Nutrição","Médio","A anemia ferropriva está diretamente relacionada à deficiência de qual mineral na alimentação?","Ferro","Sódio","Flúor","Iodo","O ferro é componente essencial da hemoglobina; sua falta reduz a oxigenação e causa fadiga."],
  ["saude-13","saude","Saúde Pública e SUS","Difícil","Qual lei federal de 1990 regulamenta a participação da comunidade na gestão e o financiamento do SUS?","Lei 8.142/1990","Lei Maria da Penha","Estatuto da Criança e do Adolescente","Lei 9.394/1996 (LDB)","A Lei 8.142 instituiu as Conferências e Conselhos de Saúde, assegurando controle social sobre o sistema."],
  ["saude-14","saude","Cardiologia e Lipídios","Médio","Qual fração do colesterol costuma ser chamada de \"bom colesterol\" por remover excesso das artérias?","HDL","LDL","VLDL","Triglicerídeos","O HDL transporta o excesso de colesterol dos tecidos de volta ao fígado para eliminação."],
  ["saude-15","saude","Saúde Mental","Fácil","O que caracteriza a chamada \"higiene do sono\"?","Hábitos regulares que favorecem o adormecer e a qualidade do descanso noturno","Tomar bebidas energéticas antes de deitar","Usar telas com brilho máximo no escuro para cansar os olhos","Dormir em horários totalmente diferentes a cada dia","Ambiente escuro, horário estável e redução de cafeína e telas à noite melhoram significativamente o sono."],
  ["saude-16","saude","Fisiologia","Médio","Qual é a função principal do sistema linfático no corpo humano?","Drenar fluidos excedentes dos tecidos e auxiliar na defesa imunológica","Produzir exclusivamente ácido gástrico","Bombear sangue arterial para o cérebro","Controlar a contração voluntária dos ossos","Os linfonodos filtram a linfa e concentram células de defesa que combatem agentes estranhos."],
  ["saude-17","saude","Primeiros Socorros","Médio","Em caso de queimadura térmica leve (vermelhidão sem bolhas abertas), a primeira medida recomendada é:","Resfriar o local com água corrente em temperatura ambiente por vários minutos","Aplicar pasta de dente ou manteiga sobre a pele","Estourar imediatamente qualquer bolha formada","Cobrir a área com gelo seco diretamente na pele","Água corrente fria ou fresca reduz o dano térmico; produtos caseiros podem irritar e contaminar o ferimento."],
  ["saude-18","saude","Nutrição","Fácil","Qual tipo de alimento o Guia Alimentar para a População Brasileira recomenda como base da dieta?","Alimentos in natura ou minimamente processados","Alimentos ultraprocessados ricos em sódio e aditivos","Refrigerantes e embutidos industriais","Suplementos sintéticos em substituição a todas as refeições","Frutas, verduras, legumes, grãos, ovos e preparações culinárias caseiras oferecem maior densidade nutricional."],
  ["saude-19","saude","Endocrinologia","Médio","A deficiência de iodo no organismo está classicamente associada a alterações em qual glândula?","Tireoide","Hipófise","Suprarrenal","Timo","O iodo é necessário para a síntese dos hormônios T3 e T4 da tireoide; sua carência pode causar bócio."],
  ["saude-20","saude","Imunologia","Difícil","Qual diferença distingue a imunização ativa (vacina) da imunização passiva (soro)?","A vacina estimula o corpo a produzir anticorpos e memória; o soro entrega anticorpos prontos","O soro cria memória permanente para a vida inteira","A vacina só serve depois que o veneno já entrou no sangue","Ambos atuam exatamente da mesma forma imediata","Vacinas previnem ao gerar memória imunológica; soros tratam emergências como picadas de serpentes."],
  ["saude-21","saude","Saúde Pública e SUS","Médio","Qual é a porta de entrada preferencial do usuário na rede de serviços do SUS?","Atenção Primária à Saúde (UBS / Saúde da Família)","Unidade de Terapia Intensiva (UTI)","Transplante de órgãos de alta complexidade","Laboratórios privados internacionais","A Atenção Primária resolve a maioria dos problemas de saúde, acompanha famílias continuamente e coordena o cuidado."],
  ["saude-22","saude","Infectologia","Fácil","Qual medida diária é mais eficaz para prevenir doenças de transmissão fecal-oral, como hepatite A?","Saneamento básico, água tratada e lavagem adequada das mãos","Uso de protetor solar fator 50","Redução da iluminação ambiente","Alongamento muscular apenas aos domingos","Higiene pessoal e acesso à água potável interrompem a contaminação por alimentos e água."],
  ["saude-23","saude","Fisiologia","Difícil","O neurotransmissor fortemente associado à regulação do humor, bem-estar e ciclo sono-vigília é:","Serotonina","Insulina","Bilirrubina","Queratina","A serotonina atua no sistema nervoso central e no trato digestivo, além de ser precursora da melatonina."],
  ["saude-24","saude","Nutrição","Médio","Qual vitamina hidrossolúvel atua como antioxidante e auxilia na absorção do ferro de origem vegetal?","Vitamina C (ácido ascórbico)","Vitamina A","Vitamina E","Vitamina D","Consumir frutas cítricas junto a refeições com feijão ou folhas verdes melhora a absorção do ferro não heme."],
  ["saude-25","saude","Saúde Mental","Médio","A síndrome de Burnout é definida pela OMS como um fenômeno ligado especificamente ao:","Estresse crônico no ambiente de trabalho não gerenciado com sucesso","Excesso de exposição à água do mar","Consumo moderado de fibras alimentares","Envelhecimento natural dos ossos","Ela envolve exaustão emocional, distanciamento mental do trabalho e redução da sensação de eficácia profissional."],
  ["saude-26","saude","Fisiologia","Difícil","No processo de respiração humana, onde exatamente ocorrem as trocas gasosas entre ar e sangue?","Alvéolos pulmonares","Traqueia","Laringe","Fossas nasais","Os alvéolos possuem paredes finíssimas e extensa rede de capilares que facilitam a hematose (O₂ entra, CO₂ sai)."],
  ["saude-27","saude","Prevenção","Fácil","O exame preventivo Papanicolau é fundamental para a detecção precoce de qual câncer?","Câncer do colo do útero","Câncer de pulmão","Câncer de pele","Câncer de próstata","Aliado à vacinação contra o HPV, o rastreamento periódico reduz drasticamente a mortalidade."],
  ["saude-28","saude","Atividade Física","Médio","Qual benefício é particularmente característico do treinamento de força (musculação) em adultos e idosos?","Preservação de massa muscular, densidade óssea e autonomia funcional","Redução permanente da capacidade respiratória","Desgaste obrigatório de todas as articulações saudáveis","Interrupção da produção de proteínas musculares","Exercícios resistidos ajudam a prevenir sarcopenia, osteoporose e quedas ao longo do envelhecimento."],
  ["saude-29","saude","Endocrinologia","Médio","Qual diferença básica distingue o diabetes tipo 1 do diabetes tipo 2?","O tipo 1 costuma envolver destruição autoimune das células que fazem insulina; o tipo 2 liga-se à resistência à insulina","O tipo 2 só ocorre em crianças recém-nascidas","O tipo 1 é causado apenas por consumo de sal","Não existe qualquer diferença entre os dois quadros","Enquanto o tipo 1 geralmente requer reposição de insulina, o tipo 2 tem forte associação com hábitos de vida e genética."],
  ["saude-30","saude","Saúde Ambiental","Fácil","Qual fator ambiental urbano aumenta significativamente o risco de doenças respiratórias crônicas?","Material particulado fino da poluição atmosférica","Vegetação urbana densa em parques públicos","Ciclovias arborizadas longe do trânsito","Áreas verdes permeáveis em bairros residenciais","Partículas como PM2,5 penetram profundamente nos pulmões e agravam asma, bronquite e quadros cardiovasculares."],
  ["saude-31","saude","Fisiologia","Difícil","O que acontece nos músculos durante esforços curtos e muito intensos quando falta oxigênio suficiente?","A glicólise anaeróbia acelera e forma lactato","As células param completamente de usar energia","Os pulmões deixam de trocar gás carbônico","A frequência cardíaca cai a zero temporariamente","O lactato também funciona como substrato energético reaproveitado pelo próprio corpo durante a recuperação."],
  ["saude-32","saude","Hidratação","Fácil","Qual sinal cotidiano simples indica com frequência que a pessoa pode estar ingerindo pouca água?","Urina muito escura e com odor mais forte","Urina clara e transparente o dia inteiro","Ausência total de sede durante exercício intenso","Aumento repentino da visão noturna","Em geral, urina de cor amarelo-claro sinaliza boa hidratação, embora medicamentos e vitaminas possam alterar a tonalidade."],
  ["saude-33","saude","Fisiologia","Fácil","Qual órgão do corpo humano atua como bomba principal do sistema circulatório?","Coração","Pulmão","Baço","Fígado","O coração impulsiona o sangue rico em oxigênio para os tecidos e envia o sangue venoso aos pulmões."],
  ["saude-34","saude","Nutrição","Fácil","Qual nutriente fornece energia rápida e inclui pães, arroz, frutas e massas?","Carboidratos","Vitaminas","Sais minerais","Água","Os carboidratos são a principal fonte energética imediata para o cérebro e músculos."],
  ["saude-35","saude","Nutrição","Fácil","Qual mineral é essencial para a formação e manutenção de ossos e dentes fortes?","Cálcio","Mercúrio","Chumbo","Carbono","Encontrado em laticínios, vegetais verde-escuros e gergelim, o cálcio também participa da contração muscular."],
  ["saude-36","saude","Higiene e Prevenção","Fácil","Qual hábito diário é a base principal para prevenir cáries e gengivite?","Escovação após as refeições com creme dental fluoretado e uso de fio dental","Evitar beber água durante o dia inteiro","Consumir açúcar antes de dormir sem escovar os dentes","Usar apenas enxaguante uma vez por semana","A escovação e o fio dental removem a placa bacteriana responsável por desmineralizar o esmalte."],
  ["saude-37","saude","Imunologia","Fácil","Qual é a principal finalidade das vacinas recomendadas no calendário nacional?","Prevenir doenças graves estimulando defesas específicas do organismo","Substituir a necessidade de alimentação equilibrada","Tratar fraturas ósseas instantaneamente","Eliminar a necessidade de sono noturno","A vacinação é uma das medidas de saúde pública mais eficazes da história."],
  ["saude-38","saude","Saúde Pública","Fácil","No Brasil, qual número de telefone aciona gratuitamente o SAMU em emergências médicas?","192","190","193","100","O Serviço de Atendimento Móvel de Urgência (192) presta socorro pré-hospitalar 24 horas por dia."],
  ["saude-39","saude","Fisiologia","Fácil","Qual parte do olho humano ajuda a regular a quantidade de luz que entra?","Pupila (controlada pela íris)","Tímpano","Córtex auditivo","Cóclea","Em ambientes claros a pupila se contrai; no escuro ela se dilata para captar mais luz."],
  ["saude-40","saude","Saúde Geral","Fácil","A prática de protetor solar diariamente ajuda principalmente a prevenir:","Queimaduras solares, envelhecimento precoce e câncer de pele","Infecções urinárias agudas","Anemia por falta de ferro","Miastenia muscular","A radiação ultravioleta (UVA/UVB) danifica o DNA das células da pele ao longo do tempo."],
  ["saude-41","saude","Nutrição","Médio","Qual benefício está diretamente associado ao consumo regular de fibras alimentares?","Melhora do trânsito intestinal, controle glicêmico e maior saciedade","Aumento imediato da pressão arterial","Redução da absorção de oxigênio pelos pulmões","Substituição completa das proteínas da dieta","Fibras presentes em frutas, aveia e leguminosas também alimentam a microbiota intestinal benéfica."],
  ["saude-42","saude","Fisiologia","Médio","Qual órgão desempenha papel central na filtragem do sangue para formar a urina?","Rins","Vesícula biliar","Esôfago","Apêndice","Os rins também ajudam a regular a pressão arterial e o equilíbrio de líquidos e eletrólitos."],
  ["saude-43","saude","Cardiologia","Médio","Qual é a principal causa de risco modificável para infarto e AVC no mundo?","Combinação de hipertensão, tabagismo, sedentarismo e colesterol elevado","Ingestão diária de água filtrada","Prática regular de caminhadas leves","Uso de cinto de segurança no carro","Mudanças de estilo de vida e acompanhamento médico reduzem significativamente eventos cardiovasculares."],
  ["saude-44","saude","Nutrição","Médio","Qual macronutriente é essencial para construção e reparação muscular e enzimática?","Proteínas","Sódio","Corantes alimentares","Álcool etílico","Proteínas são compostas por aminoácidos indispensáveis para tecidos, hormônios e anticorpos."],
  ["saude-45","saude","Imunologia","Médio","As plaquetas presentes no sangue atuam principalmente em qual processo?","Coagulação sanguínea para conter sangramentos","Produção de lágrimas nos olhos","Digestão de amido na boca","Transmissão de impulsos elétricos nos ossos","Quando um vaso sanguíneo é lesionado, as plaquetas se agrupam para formar um tampão protetor."],
  ["saude-46","saude","Epidemiologia","Médio","Qual doença infecciosa causada por bactéria afeta com frequência os pulmões e exige tratamento prolongado gratuito no SUS?","Tuberculose","Dengue","Sarampo","Catapora","O abandono precoce dos medicamentos contra tuberculose pode gerar bactérias resistentes."],
  ["saude-47","saude","Saúde Mental","Médio","Qual prática diária possui forte evidência científica na redução de sintomas leves de ansiedade e estresse?","Atividade física regular, sono adequado e técnicas de respiração","Isolamento completo e privação de sono","Consumo excessivo de cafeína à noite","Excesso de telas antes de dormir","O exercício libera endorfinas e melhora a qualidade do sono e do humor."],
  ["saude-48","saude","Fisiologia","Médio","Qual glândula produz a bile, substância armazenada na vesícula que auxilia na digestão de gorduras?","Fígado","Pâncreas","Baço","Próstata","A bile emulsifica gorduras no intestino delgado, facilitando a ação das enzimas digestivas."],
  ["saude-49","saude","Saúde Pública e SUS","Médio","O programa do SUS que realiza transplantes e vacinação nacional em larga escala é conhecido pela sigla:","PNI (Programa Nacional de Imunizações, no caso das vacinas)","IBGE","INMET","ANAC","O PNI é referência mundial na oferta gratuita de vacinas pelo sistema público."],
  ["saude-50","saude","Primeiros Socorros","Médio","Qual é a conduta inicial adequada diante de uma suspeita de fratura óssea em um membro?","Imobilizar o local na posição encontrada sem tentar colocar o osso no lugar e buscar atendimento","Puxar o membro com força até estalar","Aplicar calor intenso imediatamente e caminhar sobre o local","Massagear vigorosamente a região inchada","Movimentar uma fratura pode agravar lesões em vasos sanguíneos e nervos vizinhos."],
  ["saude-51","saude","Endocrinologia","Médio","Qual hormônio secretado principalmente à noite ajuda a sinalizar ao corpo que é hora de dormir?","Melatonina","Adrenalina","Testosterona","Glucagon","A luz azul de telas à noite inibe a produção natural de melatonina."],
  ["saude-52","saude","Infectologia","Médio","O uso correto do preservativo previne principalmente:","Infecções sexualmente transmissíveis (ISTs) e gravidez não planejada","Apenas alergias respiratórias","Fraturas esportivas","Deficiência de vitamina D","O preservativo atua como barreira física acessível e eficaz."],
  ["saude-53","saude","Nutrição","Médio","Qual tipo de gordura industrial deve ser evitado ao máximo por elevar o LDL e reduzir o HDL?","Gordura trans","Gordura monoinsaturada do azeite de oliva","Ômega-3 presente em peixes","Gorduras naturais de castanhas em moderação","A gordura trans está fortemente ligada ao aumento de doenças cardiovasculares."],
  ["saude-54","saude","Fisiologia","Médio","Qual é a faixa média normal de frequência cardíaca em repouso para a maioria dos adultos saudáveis?","60 a 100 batimentos por minuto","20 a 35 batimentos por minuto","140 a 180 batimentos por minuto","5 a 15 batimentos por minuto","Atletas de resistência bem condicionados podem apresentar valores ligeiramente abaixo de 60 bpm em repouso."],
  ["saude-55","saude","Prevenção","Médio","Qual é a temperatura corporal axilar habitualmente considerada estado febril em adultos?","A partir de 37,8 °C","35,0 °C","36,2 °C","42,5 °C","A febre é uma resposta de defesa do organismo, geralmente associada a processos infecciosos ou inflamatórios."],
  ["saude-56","saude","Saúde Bucal e Alimentação","Fácil","Por que o consumo excessivo de sódio na dieta preocupa médicos e nutricionistas?","Está associado à elevação da pressão arterial e risco cardiovascular","Aumenta diretamente o comprimento dos ossos","Impede a visão de cores escuras","Provoca excesso de oxigênio no sangue","Grande parte do sódio consumido vem de ultraprocessados, temperos prontos e embutidos."],
  ["saude-57","saude","Fisiologia","Difícil","Qual é a principal função da bainha de mielina presente em muitos neurônios?","Acelerar a condução do impulso nervoso ao longo do axônio","Armazenar glicogênio no estômago","Filtrar o plasma sanguíneo nos pulmões","Produzir enzimas digestivas na boca","Doenças desmielinizantes comprometem a velocidade e a precisão da comunicação neural."],
  ["saude-58","saude","Imunologia","Difícil","Quais células do sistema imune são responsáveis pela produção específica de anticorpos?","Plasmócitos (derivados dos linfócitos B)","Hemácias maduras","Osteócitos","Queratinócitos","Após o contato com antígenos, linfócitos B diferenciam-se em plasmócitos e células de memória."],
  ["saude-59","saude","Epidemiologia","Difícil","Quando uma doença ocorre de forma esperada e constante em determinada região geográfica, ela é classificada como:","Endemia","Pandemia","Surto global imediato","Anomalia térmica","A malária em certas áreas da Amazônia é um exemplo clássico de endemia."],
  ["saude-60","saude","Endocrinologia","Difícil","Qual hormônio eleva a glicemia quando há queda de açúcar no sangue, estimulando o fígado a liberar glicose?","Glucagon","Insulina","Melatonina","Prolactina","O glucagon e a insulina trabalham de forma antagônica para manter a glicemia estável."],
  ["saude-61","saude","Nutrição","Difícil","A deficiência grave de vitamina B12 pode provocar principalmente:","Anemia megaloblástica e alterações neurológicas como formigamentos","Aumento de estatura acelerado","Hipertireoidismo súbito","Imunidade total contra vírus","Por estar presente sobretudo em fontes animais, pessoas em dieta vegana precisam de suplementação orientada."],
  ["saude-62","saude","Fisiologia","Difícil","Qual estrutura do ouvido interno é responsável por converter vibrações sonoras em impulsos nervosos?","Cóclea","Íris","Faringe","Úvula","Localizada na orelha interna, a cóclea contém células ciliadas que respondem a diferentes frequências."],
  ["saude-63","saude","Saúde Pública e SUS","Difícil","Qual lei orgânica de 1990 definiu as condições para promoção, proteção e recuperação da saúde no SUS?","Lei 8.080/1990","Código Civil de 2002","Lei Áurea","Marco Civil da Internet","A Lei 8.080 e a Lei 8.142 formam a base legal da organização e funcionamento do SUS."],
  ["saude-64","saude","Primeiros Socorros","Difícil","Durante a reanimação cardiopulmonar (RCP) em adultos, qual faixa de compressões por minuto é recomendada pelas diretrizes atuais?","100 a 120 compressões por minuto","20 a 30 compressões por minuto","200 a 240 compressões por minuto","10 a 15 compressões por minuto","Compressões firmes e contínuas no centro do tórax mantêm a perfusão cerebral e cardíaca até a chegada do socorro."]
]
JSON;

$RAW_QUESTIONS = json_decode($QUESTIONS_JSON, true);
if (!is_array($RAW_QUESTIONS)) { $RAW_QUESTIONS = []; }

$Q_MAP = [];
foreach ($RAW_QUESTIONS as $row) {
    $Q_MAP[$row[0]] = ['id' => $row[0], 'theme' => $row[1], 'correct' => 'a'];
}

if (isset($_GET['api'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    $dir = __DIR__ . '/dados';
    $file = $dir . '/quiz.json';
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    $ht = $dir . '/.htaccess';
    if (!file_exists($ht)) {
        @file_put_contents($ht, "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n");
    }

    function j_out($data, $code = 200) {
        http_response_code($code);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    function j_err($msg, $code = 400) {
        j_out(['ok' => false, 'error' => $msg], $code);
    }
    function issue_token(&$db, $u) {
        $t = bin2hex(random_bytes(24));
        $db['u'][$u]['t'][] = hash('sha256', $t);
        $db['u'][$u]['t'] = array_slice($db['u'][$u]['t'], -5);
        return $t;
    }
    function set_auth_cookie($user, $tok, $clear = false) {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        $exp = $clear ? (time() - 3600) : (time() + 60 * 60 * 24 * 30);
        setcookie('saber_tok', $clear ? '' : ($user . ':' . $tok), [
            'expires' => $exp,
            'path' => '/',
            'httponly' => true,
            'secure' => $secure,
            'samesite' => 'Lax',
        ]);
    }
    function build_rankings($db, $themes) {
        $r = [];
        foreach ($themes as $t) {
            $l = [];
            foreach ($db['u'] as $name => $rec) {
                $s = (int)($rec['s'][$t] ?? 0);
                if ($s > 0) { $l[] = ['u' => (string)$name, 's' => $s]; }
            }
            usort($l, function($a, $b) { return $b['s'] <=> $a['s']; });
            $r[$t] = array_slice($l, 0, 10);
        }
        return $r;
    }
    function save_db($dir, $file, $db) {
        $json = json_encode($db, JSON_UNESCAPED_UNICODE);
        $tmp = $dir . '/quiz.' . bin2hex(random_bytes(4)) . '.tmp';
        if (@file_put_contents($tmp, $json) !== false && @rename($tmp, $file)) {
            return;
        }
        @unlink($tmp);
        file_put_contents($file, $json);
    }

    $THEMES = ['tech', 'geral', 'mat', 'saude', 'misto'];
    $MIN_TIME = 5.0;
    $MAX_TIME = 60.0;
    $START_SHIELDS = 3;
    $PTS_CORRECT = 100;
    $MAX_SPEED_PTS = 60;

    $lk = fopen($dir . '/.lock', 'c');
    if ($lk) { flock($lk, LOCK_EX); }
    $db = is_file($file) ? json_decode(@file_get_contents($file), true) : null;
    if (!is_array($db) || !isset($db['u']) || !is_array($db['u'])) { $db = ['u' => []]; }

    $rawIn = file_get_contents('php://input');
    $in = json_decode($rawIn, true);
    if (!is_array($in)) { $in = []; }
    $action = (string)$_GET['api'];

    $u = strtolower(trim((string)($in['user'] ?? '')));
    $tk = (string)($in['token'] ?? '');
    if (($u === '' || $tk === '') && !empty($_COOKIE['saber_tok'])) {
        $parts = explode(':', (string)$_COOKIE['saber_tok'], 2);
        if (count($parts) === 2) {
            if ($u === '') { $u = strtolower(trim($parts[0])); }
            if ($tk === '') { $tk = $parts[1]; }
        }
    }

    $logged = false;
    $tok = null;
    $dirty = false;
    if ($u !== '' && $tk !== '' && isset($db['u'][$u])) {
        $h = hash('sha256', $tk);
        foreach (($db['u'][$u]['t'] ?? []) as $saved) {
            if (hash_equals((string)$saved, $h)) { $logged = true; break; }
        }
    }

    $extra = [];

    if ($action === 'register') {
        $userIn = strtolower(trim((string)($in['user'] ?? '')));
        $pass = (string)($in['pass'] ?? '');
        if (!preg_match('/^[a-z0-9_.-]{3,20}$/', $userIn)) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Use de 3 a 20 caracteres (letras, números, _, . ou -).');
        }
        if (strlen($pass) < 4 || strlen($pass) > 72) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('A senha precisa ter entre 4 e 72 caracteres.');
        }
        if (isset($db['u'][$userIn])) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Esse nome de usuário já está em uso.', 409);
        }
        $db['u'][$userIn] = [
            'h' => password_hash($pass, PASSWORD_DEFAULT),
            's' => [],
            't' => [],
            'seen' => [],
            'hist' => [],
        ];
        $u = $userIn;
        $tok = issue_token($db, $u);
        set_auth_cookie($u, $tok, false);
        $logged = true;
        $dirty = true;
    } elseif ($action === 'login') {
        $userIn = strtolower(trim((string)($in['user'] ?? '')));
        $pass = (string)($in['pass'] ?? '');
        if (!isset($db['u'][$userIn]) || !password_verify($pass, (string)($db['u'][$userIn]['h'] ?? ''))) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Usuário ou senha incorretos.', 401);
        }
        $u = $userIn;
        $tok = issue_token($db, $u);
        set_auth_cookie($u, $tok, false);
        $logged = true;
        $dirty = true;
    } elseif ($action === 'logout') {
        if ($logged && $tk !== '') {
            $h = hash('sha256', $tk);
            $db['u'][$u]['t'] = array_values(array_filter(
                $db['u'][$u]['t'] ?? [],
                function($x) use ($h) { return !hash_equals((string)$x, $h); }
            ));
            $dirty = true;
        }
        set_auth_cookie('', '', true);
        $logged = false;
        $u = '';
    } elseif ($action === 'reset') {
        if (!$logged) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Sessão expirada. Entre novamente.', 401);
        }
        $th = (string)($in['theme'] ?? 'all');
        if ($th === 'all' || $th === 'misto') {
            $db['u'][$u]['seen'] = [];
        } elseif (in_array($th, ['tech', 'geral', 'mat', 'saude'], true)) {
            $db['u'][$u]['seen'] = array_values(array_filter(
                $db['u'][$u]['seen'] ?? [],
                function($qid) use ($Q_MAP, $th) {
                    return isset($Q_MAP[$qid]) && $Q_MAP[$qid]['theme'] !== $th;
                }
            ));
        }
        $dirty = true;
    } elseif ($action === 'score') {
        if (!$logged) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Sessão expirada. Entre novamente.', 401);
        }
        $th = (string)($in['theme'] ?? '');
        $ansList = $in['answers'] ?? [];
        $isReview = !empty($in['isReview']);
        $timerEnabled = array_key_exists('timerEnabled', $in) ? (bool)$in['timerEnabled'] : true;
        $rawLimit = isset($in['timerSeconds']) ? (float)$in['timerSeconds'] : 10.0;
        if (!is_finite($rawLimit)) { $rawLimit = 10.0; }
        $timerLimit = max($MIN_TIME, min($MAX_TIME, round($rawLimit)));
        $rawHits = isset($in['enemyHits']) ? (int)$in['enemyHits'] : 0;
        $enemyHits = max(0, min($START_SHIELDS, $rawHits));

        if (!in_array($th, $THEMES, true)) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Tema inválido.');
        }
        if (!is_array($ansList) || count($ansList) > 32 || (count($ansList) === 0 && $enemyHits < $START_SHIELDS)) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Lista de respostas inválida.');
        }

        $used = [];
        $hits = 0;
        $streak = 0;
        $bestStreak = 0;
        $basePts = 0;
        $speedPts = 0;
        $streakPts = 0;
        $shieldsLeft = max(0, $START_SHIELDS - $enemyHits);

        foreach ($ansList as $entry) {
            if (!is_array($entry)) { continue; }
            $qid = (string)($entry['id'] ?? '');
            if (!isset($Q_MAP[$qid]) || isset($used[$qid])) { continue; }
            if ($th !== 'misto' && $Q_MAP[$qid]['theme'] !== $th) { continue; }
            $used[$qid] = true;

            $sel = (string)($entry['selectedOptionId'] ?? '');
            $tl = isset($entry['timeLeftSec']) ? (float)$entry['timeLeftSec'] : 0.0;
            if (!is_finite($tl)) { $tl = 0.0; }
            $tl = $timerEnabled ? max(0.0, min($timerLimit, $tl)) : 0.0;

            $inTime = !$timerEnabled || $tl > 0;
            if ($sel === 'a' && $inTime) {
                $hits++;
                $streak++;
                if ($streak > $bestStreak) { $bestStreak = $streak; }
                $basePts += $PTS_CORRECT;
                if ($timerEnabled) {
                    $speedPts += (int)round(($tl / $timerLimit) * $MAX_SPEED_PTS);
                }
                if ($streak > 1) {
                    $streakPts += min(60, ($streak - 1) * 15);
                }
            } else {
                $streak = 0;
                $shieldsLeft = max(0, $shieldsLeft - 1);
            }
        }

        $totalQ = count($used);
        if ($totalQ === 0 && $enemyHits < $START_SHIELDS) {
            if ($lk) { flock($lk, LOCK_UN); fclose($lk); }
            j_err('Nenhuma resposta válida enviada.');
        }

        $totalPts = $basePts + $speedPts + $streakPts;
        $defeated = ($shieldsLeft === 0);

        $seenMap = array_flip($db['u'][$u]['seen'] ?? []);
        foreach (array_keys($used) as $qid) { $seenMap[$qid] = true; }
        $db['u'][$u]['seen'] = array_slice(array_values(array_keys($seenMap)), -500);

        $isNewRecord = false;
        if (!$isReview) {
            $prev = (int)($db['u'][$u]['s'][$th] ?? 0);
            if ($totalPts > $prev) {
                $db['u'][$u]['s'][$th] = $totalPts;
                $isNewRecord = true;
            }
        }

        if (!isset($db['u'][$u]['hist']) || !is_array($db['u'][$u]['hist'])) {
            $db['u'][$u]['hist'] = [];
        }
        array_unshift($db['u'][$u]['hist'], [
            'id' => (string)round(microtime(true) * 1000),
            'theme' => $th,
            'date' => gmdate('c'),
            'score' => $totalPts,
            'hits' => $hits,
            'total' => $totalQ,
            'bestStreak' => $bestStreak,
            'isReview' => $isReview,
            'defeated' => $defeated,
        ]);
        $db['u'][$u]['hist'] = array_slice($db['u'][$u]['hist'], 0, 30);
        $dirty = true;

        $extra['breakdown'] = [
            'basePoints' => $basePts,
            'speedBonus' => $speedPts,
            'streakBonus' => $streakPts,
            'totalPoints' => $totalPts,
            'hits' => $hits,
            'total' => $totalQ,
            'bestStreak' => $bestStreak,
            'shieldsLeft' => $shieldsLeft,
            'defeated' => $defeated,
        ];
        $extra['isNewRecord'] = $isNewRecord;
    }

    if ($dirty) { save_db($dir, $file, $db); }
    if ($lk) { flock($lk, LOCK_UN); fclose($lk); }

    $rankings = build_rankings($db, $THEMES);
    if (isset($extra['breakdown']) && $logged) {
        $th = (string)($in['theme'] ?? '');
        $pos = null;
        foreach (($rankings[$th] ?? []) as $idx => $item) {
            if ($item['u'] === $u) { $pos = $idx + 1; break; }
        }
        $extra['rankPosition'] = $pos;
    }

    $res = [
        'ok' => true,
        'auth' => $logged,
        'user' => $logged ? $u : null,
        'r' => $rankings,
        'profile' => $logged ? [
            'scores' => (object)($db['u'][$u]['s'] ?? []),
            'seenIds' => array_values($db['u'][$u]['seen'] ?? []),
            'history' => array_values($db['u'][$u]['hist'] ?? []),
        ] : null,
    ];
    if ($tok) { $res['token'] = $tok; }
    foreach ($extra as $k => $v) { $res[$k] = $v; }
    j_out($res);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Saber em Jogo — Missão Espacial</title>
<meta name="description" content="Jogo educativo em tela cheia no espaço: pilote com o mouse, acerte em até 10s para disparar e evolua seu arsenal a cada 4 ondas.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=IBM+Plex+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --bg-canvas: #050814;
  --bg-surface: rgba(11, 18, 38, 0.86);
  --bg-surface-soft: rgba(15, 25, 52, 0.72);
  --bg-elevated: rgba(24, 38, 74, 0.92);
  --border-subtle: rgba(125, 162, 232, 0.16);
  --border-strong: rgba(125, 195, 252, 0.36);
  --text-primary: #f1f5ff;
  --text-secondary: #9fb2d9;
  --text-muted: #6f84b0;
  --sky: #38bdf8;
  --sky-btn: #0284c7;
  --emerald: #34d399;
  --amber: #f59e0b;
  --rose: #fb7185;
  --font-display: 'Bricolage Grotesque', system-ui, sans-serif;
  --font-body: 'Plus Jakarta Sans', system-ui, sans-serif;
  --font-mono: 'IBM Plex Mono', ui-monospace, monospace;
}
* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; background: var(--bg-canvas); color: var(--text-primary); font-family: var(--font-body); min-height: 100vh; }
body { overflow-x: hidden; }
#starfield { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; }
.mono { font-family: var(--font-mono); font-variant-numeric: tabular-nums; }
.display { font-family: var(--font-display); }
.panel { background: var(--bg-surface); border: 1px solid var(--border-subtle); backdrop-filter: blur(12px); border-radius: 18px; }
header.topbar { position: sticky; top: 0; z-index: 20; background: rgba(5, 8, 20, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border-subtle); }
.topbar-inner { max-width: 1120px; margin: 0 auto; padding: 12px 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.brand { display: flex; align-items: center; gap: 10px; font-family: var(--font-display); font-weight: 700; font-size: 18px; color: var(--text-primary); cursor: pointer; background: none; border: 0; }
.brand-dot { width: 10px; height: 10px; border-radius: 999px; background: var(--sky); box-shadow: 0 0 12px var(--sky); }
nav.nav-links { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
.nav-btn { background: transparent; border: 0; color: var(--text-secondary); padding: 7px 12px; border-radius: 10px; font: 500 14px var(--font-body); cursor: pointer; transition: .18s; }
.nav-btn:hover { color: var(--text-primary); background: rgba(255,255,255,0.04); }
.nav-btn.active { color: var(--text-primary); background: var(--bg-elevated); }
.btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border-radius: 12px; font: 600 14px var(--font-body); cursor: pointer; border: 1px solid transparent; transition: .18s; }
.btn-primary { background: var(--sky-btn); color: #fff; }
.btn-primary:hover { background: #0ea5e9; }
.btn-ghost { background: transparent; color: var(--text-primary); border-color: var(--border-strong); }
.btn-ghost:hover { background: var(--bg-elevated); }
.btn-soft { background: var(--bg-surface-soft); color: var(--text-primary); border-color: var(--border-subtle); }
.btn-soft:hover { border-color: var(--border-strong); }
main { position: relative; z-index: 10; max-width: 1120px; margin: 0 auto; padding: 28px 20px 56px; }
.hidden { display: none !important; }
.fade-in { animation: viewEnter .26s ease-out; }
@keyframes viewEnter { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
@keyframes floatY { 0%,100% { transform: translate(-50%,-50%) translateY(0); } 50% { transform: translate(-50%,-50%) translateY(-6px); } }

.auth-grid { display: grid; gap: 20px; grid-template-columns: 1fr; }
@media (min-width: 900px) { .auth-grid { grid-template-columns: 7fr 5fr; } }
.auth-stage { position: relative; min-height: 400px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; padding: 28px; }
.auth-form-card { padding: 28px; display: flex; flex-direction: column; justify-content: center; }
.tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 4px; background: var(--bg-surface-soft); padding: 4px; border-radius: 12px; margin-top: 20px; }
.tab-btn { border: 0; background: transparent; color: var(--text-secondary); padding: 9px; border-radius: 9px; font: 500 14px var(--font-body); cursor: pointer; }
.tab-btn.active { background: var(--bg-elevated); color: var(--text-primary); }
label { display: block; font-size: 13px; color: var(--text-secondary); margin: 14px 0 6px; }
input[type="text"], input[type="password"] { width: 100%; padding: 11px 14px; border-radius: 11px; border: 1px solid var(--border-subtle); background: var(--bg-surface-soft); color: var(--text-primary); font: 400 15px var(--font-body); outline: none; }
input:focus { border-color: var(--sky); }
.err { min-height: 20px; margin: 10px 0 6px; font-size: 13px; color: var(--rose); }

.menu-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
.diff-group { display: inline-flex; gap: 3px; padding: 4px; border-radius: 12px; background: var(--bg-surface); border: 1px solid var(--border-subtle); }
.diff-btn { border: 0; background: transparent; color: var(--text-secondary); padding: 6px 12px; border-radius: 8px; font: 500 12px var(--font-body); cursor: pointer; }
.diff-btn.active { background: var(--bg-elevated); color: var(--text-primary); }
.menu-grid { display: grid; gap: 20px; grid-template-columns: 1fr; }
@media (min-width: 900px) { .menu-grid { grid-template-columns: 8fr 4fr; } }
.map-stage { position: relative; min-height: 410px; overflow: hidden; padding: 16px; }
.planet-node { position: absolute; transform: translate(-50%, -50%); background: none; border: 0; color: var(--text-primary); cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 6px; animation: floatY 5.5s ease-in-out infinite; }
.planet-ring { display: inline-flex; padding: 6px; border-radius: 999px; border: 1.5px solid transparent; transition: .2s; }
.planet-node:hover .planet-ring, .planet-node.focused .planet-ring { transform: scale(1.09); border-color: var(--accent, var(--sky)); }
.console { padding: 24px; display: flex; flex-direction: column; justify-content: space-between; gap: 18px; }
.timer-box { margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border-subtle); display: flex; flex-direction: column; gap: 8px; }
.preset-row { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; }
.preset-btn { border: 1px solid var(--border-subtle); background: var(--bg-surface-soft); color: var(--text-secondary); padding: 5px 9px; border-radius: 8px; font: 600 12px var(--font-mono); cursor: pointer; }
.preset-btn.active { border-color: var(--sky); background: var(--bg-elevated); color: #e0f2fe; }
.num-sec { width: 62px; padding: 5px 8px; border-radius: 8px; border: 1px solid var(--border-subtle); background: var(--bg-surface-soft); color: var(--text-primary); font: 600 12px var(--font-mono); text-align: center; outline: none; }
.num-sec:focus { border-color: var(--sky); }
.bar-bg { height: 8px; border-radius: 999px; background: var(--bg-surface-soft); overflow: hidden; }
.bar-fill { height: 100%; border-radius: 999px; transition: width .3s ease; }

/* FULLSCREEN ARENA */
#view-game {
  position: fixed; inset: 0; z-index: 40;
  width: 100vw; height: 100dvh; overflow: hidden;
  display: flex; flex-direction: column; justify-content: space-between;
  background: #030612;
}
#arena { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; }
.game-hud-top {
  position: relative; z-index: 10;
  background: rgba(5, 8, 20, 0.78); backdrop-filter: blur(10px);
  border-bottom: 1px solid var(--border-subtle);
}
.game-hud-inner {
  max-width: 1120px; margin: 0 auto; padding: 10px 18px;
  display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;
  font-size: 13px;
}
.arsenal-badge {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 4px 10px; border-radius: 9px;
  background: rgba(15, 25, 52, 0.85); border: 1px solid var(--border-subtle);
  font-size: 12px; font-weight: 600;
}
.pip { width: 8px; height: 5px; border-radius: 99px; display: inline-block; background: #233152; }
.timer-rail { height: 4px; width: 100%; background: #131d36; }
.timer-fill { height: 100%; background: var(--sky); transition: width .05s linear, background-color .15s; }
.upgrade-banner {
  position: relative; z-index: 20; margin: 12px auto 0;
  display: inline-flex; align-items: center; gap: 8px;
  padding: 8px 16px; border-radius: 12px;
  background: rgba(5, 8, 20, 0.88); border: 1px solid #a78bfa;
  font-weight: 600; font-size: 13px; backdrop-filter: blur(8px);
}
.game-dock { position: relative; z-index: 10; width: 100%; padding: 8px 14px 16px; }
.game-dock-inner { max-width: 880px; margin: 0 auto; }
.q-box { background: rgba(7, 14, 33, 0.86); border: 1px solid var(--border-subtle); backdrop-filter: blur(12px); border-radius: 16px; padding: 16px 18px; }
.q-prompt { margin: 0; font-size: clamp(15px, 2.2vw, 18px); line-height: 1.35; font-weight: 600; }
.opts { margin-top: 12px; display: grid; gap: 8px; grid-template-columns: 1fr; }
@media (min-width: 640px) { .opts { grid-template-columns: 1fr 1fr; } }
.opt { display: flex; align-items: center; gap: 10px; width: 100%; min-height: 48px; padding: 9px 12px; border-radius: 12px; border: 1px solid var(--border-subtle); background: rgba(14, 25, 54, 0.9); color: var(--text-primary); text-align: left; font: 400 14px var(--font-body); cursor: pointer; transition: .14s; }
.opt:hover:not(:disabled) { border-color: var(--sky); background: var(--bg-elevated); }
.opt:disabled { cursor: default; }
.opt.right { border-color: #258063; background: rgba(14, 45, 37, 0.95); color: #ecfdf5; }
.opt.wrong { border-color: #9f3351; background: rgba(46, 21, 32, 0.95); color: #ffe4e8; }
.opt.dim { opacity: .55; }
.opt-key { width: 24px; height: 24px; flex-shrink: 0; border-radius: 6px; background: var(--bg-elevated); color: #bae6fd; display: inline-flex; align-items: center; justify-content: center; font: 600 11px var(--font-mono); }
.explain { margin-top: 12px; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--border-subtle); background: rgba(12, 22, 48, 0.95); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }

.narrow { max-width: 780px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
.metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle); padding: 18px 0; margin: 22px auto 0; max-width: 600px; }
@media (min-width: 600px) { .metrics { grid-template-columns: repeat(4, 1fr); } }
.metric-val { font: 600 22px var(--font-mono); }
.metric-lbl { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }
.list-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 20px; border-top: 1px solid var(--border-subtle); font-size: 14px; }
.list-row.me { background: var(--bg-elevated); }
</style>
</head>
<body>
<canvas id="starfield" aria-hidden="true"></canvas>

<header class="topbar">
  <div class="topbar-inner">
    <button type="button" class="brand" onclick="go('menu')">
      <span class="brand-dot"></span>
      <span>Saber em Jogo</span>
    </button>
    <nav class="nav-links" aria-label="Navegação principal">
      <button type="button" class="nav-btn" data-nav="menu" onclick="go('menu')">Mapa estelar</button>
      <button type="button" class="nav-btn" data-nav="rank" onclick="go('rank')">Ranking</button>
      <button type="button" class="nav-btn" data-nav="history" onclick="go('history')">Progresso</button>
      <button type="button" class="btn btn-soft" id="authActionBtn" style="padding:7px 14px;font-size:13px;" onclick="handleHeaderAuth()">Entrar</button>
    </nav>
  </div>
</header>

<main>
  <section id="view-auth" class="auth-grid hidden fade-in">
    <div class="panel auth-stage">
      <svg viewBox="0 0 600 420" style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;opacity:.65">
        <ellipse cx="300" cy="180" rx="220" ry="125" fill="none" stroke="#21335c" stroke-dasharray="5 8"/>
        <ellipse cx="300" cy="180" rx="135" ry="80" fill="none" stroke="#1b2a4d"/>
        <circle cx="300" cy="180" r="36" fill="#0ea5e9" fill-opacity=".18" stroke="#7dd3fc" stroke-width="1.5"/>
        <circle cx="135" cy="120" r="24" fill="#38bdf8" fill-opacity=".22" stroke="#38bdf8" stroke-width="1.5"/>
        <circle cx="465" cy="125" r="22" fill="#f59e0b" fill-opacity=".22" stroke="#f59e0b" stroke-width="1.5"/>
        <circle cx="155" cy="255" r="22" fill="#a78bfa" fill-opacity=".22" stroke="#a78bfa" stroke-width="1.5"/>
        <circle cx="445" cy="250" r="22" fill="#34d399" fill-opacity=".22" stroke="#34d399" stroke-width="1.5"/>
      </svg>
      <div style="position:relative;z-index:2;max-width:520px;">
        <p class="mono" style="margin:0 0 8px;font-size:12px;color:#7dd3fc;">Com ou sem tempo · Arsenal evolui a cada 4 ondas · 256 questões</p>
        <h1 class="display" style="margin:0;font-size:clamp(28px,4vw,40px);line-height:1.12;">Pilote sua nave e evolua seu arsenal.</h1>
        <p style="margin:10px 0 0;color:#c9d7f5;font-size:15px;line-height:1.55;">
          Mova o mouse pela tela cheia para desviar dos disparos inimigos e acerte as perguntas para contra-atacar. A cada 4 ondas sua nave desbloqueia armas mais fortes.
        </p>
      </div>
    </div>

    <div class="panel auth-form-card">
      <h2 class="display" id="authTitle" style="margin:0;font-size:26px;">Acessar estação</h2>
      <p style="margin:6px 0 0;font-size:14px;color:var(--text-secondary);">Salve seu progresso, recordes por planeta e dispute o Top 10.</p>
      <div class="tabs">
        <button type="button" class="tab-btn active" id="tabLogin" onclick="setAuthMode('login')">Entrar</button>
        <button type="button" class="tab-btn" id="tabRegister" onclick="setAuthMode('register')">Criar conta</button>
      </div>
      <form onsubmit="submitAuth(event)">
        <label for="inUser">Usuário</label>
        <input id="inUser" type="text" maxlength="20" autocomplete="username" placeholder="ex.: maria_2026">
        <label for="inPass">Senha</label>
        <input id="inPass" type="password" maxlength="72" autocomplete="current-password" placeholder="Mínimo 4 caracteres">
        <div class="err" id="authErr" role="alert"></div>
        <button type="submit" class="btn btn-primary" style="width:100%;" id="authSubmitBtn">Entrar no jogo</button>
      </form>
      <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border-subtle);text-align:center;">
        <button type="button" onclick="continueGuest()" style="background:none;border:0;color:#7dd3fc;font:500 14px var(--font-body);cursor:pointer;">
          Jogar agora sem criar conta
        </button>
      </div>
    </div>
  </section>

  <section id="view-menu" class="hidden fade-in">
    <div class="menu-head">
      <div>
        <p id="menuSubtitle" style="margin:0;font-size:14px;color:var(--text-secondary);">Modo visitante · 10s por onda · Arsenal evolui a cada 4 ondas</p>
        <h1 class="display" style="margin:4px 0 0;font-size:clamp(28px,4vw,38px);">Escolha seu destino</h1>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
        <div class="diff-group" id="diffGroup" role="group" aria-label="Dificuldade"></div>
        <button type="button" class="btn btn-soft" style="padding:8px 12px;font-size:12px;" id="soundBtnMenu" onclick="toggleSound()">Som: Ligado</button>
      </div>
    </div>

    <div class="menu-grid">
      <div class="panel map-stage">
        <svg viewBox="0 0 800 460" style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;">
          <line x1="400" y1="20" x2="400" y2="440" stroke="#1e2a4a" stroke-dasharray="4 8"/>
          <line x1="30" y1="230" x2="770" y2="230" stroke="#1e2a4a" stroke-dasharray="4 8"/>
          <ellipse cx="400" cy="230" rx="115" ry="78" fill="none" stroke="#24345e"/>
          <ellipse cx="400" cy="230" rx="265" ry="165" fill="none" stroke="#1f2d52" stroke-dasharray="6 8"/>
          <ellipse cx="400" cy="230" rx="345" ry="205" fill="none" stroke="#182342"/>
        </svg>
        <div id="planetLayer" style="position:relative;height:375px;"></div>
        <p style="position:absolute;bottom:10px;left:16px;right:16px;margin:0;text-align:center;font-size:12px;color:var(--text-muted);pointer-events:none;">
          Tela cheia · Mova o mouse para pilotar e acerte a pergunta para disparar
        </p>
      </div>

      <aside class="panel console">
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-secondary);">
            <span>Missão selecionada</span>
            <span class="mono" id="consoleRec" style="color:#38bdf8;">Recorde 0 pts</span>
          </div>
          <div style="display:flex;align-items:center;gap:14px;margin-top:16px;">
            <div id="consoleGlyph"></div>
            <div>
              <h2 class="display" id="consoleTitle" style="margin:0;font-size:22px;">Tecnologia</h2>
              <p class="mono" id="consoleMeta" style="margin:3px 0 0;font-size:12px;color:var(--text-secondary);">10 ondas · 10s cada · 3 escudos</p>
            </div>
          </div>
          <p id="consoleDesc" style="margin:14px 0 0;font-size:14px;line-height:1.5;color:var(--text-secondary);"></p>
          <div class="timer-box">
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;">
              <span style="color:var(--text-secondary);">Tempo por onda</span>
              <span class="mono" id="timerSummary" style="color:#7dd3fc;">10s</span>
            </div>
            <div class="tabs" style="margin-top:0;">
              <button type="button" class="tab-btn active" id="timerOnBtn" style="padding:7px;font-size:12px;" onclick="setTimerMode(true)">Com tempo</button>
              <button type="button" class="tab-btn" id="timerOffBtn" style="padding:7px;font-size:12px;" onclick="setTimerMode(false)">Sem tempo</button>
            </div>
            <div id="timerPicker" class="preset-row">
              <button type="button" class="preset-btn" data-sec="5" onclick="setTimerSec(5)">5s</button>
              <button type="button" class="preset-btn active" data-sec="10" onclick="setTimerSec(10)">10s</button>
              <button type="button" class="preset-btn" data-sec="15" onclick="setTimerSec(15)">15s</button>
              <button type="button" class="preset-btn" data-sec="20" onclick="setTimerSec(20)">20s</button>
              <button type="button" class="preset-btn" data-sec="30" onclick="setTimerSec(30)">30s</button>
              <input type="number" min="5" max="60" value="10" id="customSecInput" class="num-sec" aria-label="Segundos personalizados (5 a 60)" onchange="setTimerSec(this.value)">
              <span style="font-size:11px;color:var(--text-muted);">seg</span>
            </div>
          </div>

          <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border-subtle);">
            <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:7px;">
              <span style="color:var(--text-secondary);">Questões exploradas</span>
              <span class="mono" id="consoleSeen">0/64 (0%)</span>
            </div>
            <div class="bar-bg"><div class="bar-fill" id="consoleBar" style="width:3%;background:#38bdf8;"></div></div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;font-size:12px;color:var(--text-muted);">
              <span id="consoleUnseen">64 inéditas disponíveis</span>
              <button type="button" id="consoleReset" onclick="resetThemeCycle()" style="background:none;border:0;color:var(--text-secondary);cursor:pointer;font-size:12px;">Reiniciar</button>
            </div>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <button type="button" class="btn btn-primary" id="launchBtn" onclick="startMission(state.focused)">Lançar missão</button>
          <button type="button" class="btn btn-ghost hidden" id="reviewBtnMenu" onclick="startReview()">Revisar erros</button>
          <button type="button" onclick="go('rank')" style="background:none;border:0;color:var(--text-secondary);font:500 13px var(--font-body);cursor:pointer;padding:6px;">Ver ranking Top 10</button>
        </div>
      </aside>
    </div>
  </section>

  <section id="view-result" class="narrow hidden fade-in">
    <div class="panel" style="padding:32px 24px;text-align:center;">
      <div id="resGlyph"></div>
      <p id="resSub" style="margin:10px 0 0;font-size:14px;color:var(--text-secondary);"></p>
      <div class="display mono" id="resScore" style="margin-top:6px;font-size:clamp(42px,8vw,60px);font-weight:700;">0</div>
      <p style="margin:2px 0 0;font-size:14px;color:var(--text-secondary);">pontos conquistados</p>

      <div class="metrics">
        <div><div class="metric-val" id="mHits">0/0</div><div class="metric-lbl" id="mAcc">Acertos</div></div>
        <div><div class="metric-val" id="mSpeed">+0</div><div class="metric-lbl">Velocidade</div></div>
        <div><div class="metric-val" id="mStreak">0</div><div class="metric-lbl" id="mStreakBonus">Melhor combo</div></div>
        <div><div class="metric-val" id="mShields">3/3</div><div class="metric-lbl">Escudos</div></div>
      </div>

      <p id="resStatus" style="margin:18px 0 0;font-size:14px;color:var(--text-secondary);"></p>
      <div style="margin-top:22px;display:flex;flex-wrap:wrap;justify-content:center;gap:10px;">
        <button type="button" class="btn btn-primary" onclick="startMission(state.activeTheme)">Nova missão</button>
        <button type="button" class="btn btn-ghost hidden" id="resReviewBtn" onclick="startReview()">Revisar erros</button>
        <button type="button" class="btn btn-soft" onclick="state.rankTheme=state.activeTheme;go('rank')">Ranking</button>
        <button type="button" class="btn" style="color:var(--text-secondary);" onclick="go('menu')">Mapa estelar</button>
      </div>
    </div>

    <div class="panel" style="overflow:hidden;">
      <div style="padding:16px 20px;font-weight:600;font-size:17px;">Relatório da missão</div>
      <div id="resList"></div>
    </div>
  </section>

  <section id="view-rank" class="narrow hidden fade-in">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px;">
      <div>
        <p style="margin:0;font-size:14px;color:var(--text-secondary);">Melhor pontuação oficial · Acertos, velocidade (10s) e sequência</p>
        <h1 class="display" style="margin:4px 0 0;font-size:32px;">Ranking Top 10</h1>
      </div>
      <button type="button" class="btn btn-soft" onclick="refreshState()">Atualizar</button>
    </div>
    <div class="panel" style="padding:6px;display:flex;flex-wrap:wrap;gap:4px;" id="rankTabs"></div>
    <div class="panel" style="overflow:hidden;">
      <div class="list-row" style="border-top:0;font-size:12px;color:var(--text-secondary);"><span>Posição e comandante</span><span>Pontuação</span></div>
      <div id="rankList"></div>
    </div>
  </section>

  <section id="view-history" class="narrow hidden fade-in">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px;">
      <div>
        <p id="histSub" style="margin:0;font-size:14px;color:var(--text-secondary);">Progresso salvo</p>
        <h1 class="display" style="margin:4px 0 0;font-size:32px;">Diário de bordo</h1>
      </div>
      <button type="button" class="btn btn-soft" onclick="resetThemeCycle('all')">Reiniciar questões</button>
    </div>
    <div class="panel" style="padding:20px;">
      <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:14px;">
        <h2 style="margin:0;font-size:18px;">Planetas explorados</h2>
        <span class="mono" id="histTotal" style="font-size:13px;color:var(--text-secondary);">0/256 (0%)</span>
      </div>
      <div id="histBars" style="display:grid;gap:14px;"></div>
    </div>
    <div class="panel" style="overflow:hidden;">
      <div style="padding:16px 20px;font-weight:600;font-size:17px;">Missões recentes</div>
      <div id="histList"></div>
    </div>
  </section>
</main>

<!-- FULLSCREEN GAME VIEW -->
<section id="view-game" class="hidden">
  <canvas id="arena"></canvas>
  <div class="game-hud-top">
    <div class="game-hud-inner">
      <div style="display:flex;align-items:center;gap:12px;">
        <button type="button" onclick="go('menu')" style="background:none;border:0;color:var(--text-secondary);font:500 13px var(--font-body);cursor:pointer;">← Sair</button>
        <span id="hudWave" style="font-weight:600;color:#e0f2fe;">Onda 1/10</span>
        <span class="arsenal-badge" id="hudArsenal">Nv. 1 Duplo</span>
      </div>
      <div style="display:flex;align-items:center;gap:12px;">
        <span class="mono" id="hudTimer" style="font-weight:700;color:#7dd3fc;">10.0s</span>
        <span id="hudShields" style="display:inline-flex;align-items:center;gap:4px;"></span>
        <span class="mono" id="hudScore" style="font-weight:700;">0 pts</span>
        <button type="button" class="btn btn-soft" style="padding:4px 10px;font-size:12px;" id="soundBtnGame" onclick="toggleSound()">Som</button>
      </div>
    </div>
    <div class="timer-rail"><div class="timer-fill" id="timerFill"></div></div>
  </div>

  <div id="upgradeBanner" class="upgrade-banner hidden"></div>

  <div class="game-dock">
    <div class="game-dock-inner">
      <div style="display:flex;justify-content:space-between;font-size:11px;color:#9fb2d9;margin:0 4px 6px;">
        <span id="qMeta">Tecnologia</span>
        <span>Mova o mouse para desviar dos tiros · Acerte para disparar · Teclas 1–4</span>
      </div>
      <div class="q-box">
        <h2 class="q-prompt" id="qPrompt"></h2>
        <div class="opts" id="qOpts"></div>
        <div class="explain hidden" id="defeatBanner" style="border-color:#9f3351;background:rgba(46,21,32,0.92);">
          <div style="font-weight:600;font-size:13px;color:#fda4af;">Escudos destruídos pelos disparos inimigos!</div>
          <button type="button" class="btn btn-primary" style="padding:8px 14px;font-size:13px;" onclick="nextWave()">Ver relatório →</button>
        </div>
        <div class="explain hidden" id="qExplain">
          <div style="flex:1;min-width:220px;">
            <div id="explainTitle" style="font-weight:600;font-size:13px;"></div>
            <p id="explainBody" style="margin:3px 0 0;font-size:12px;line-height:1.4;color:var(--text-secondary);"></p>
          </div>
          <button type="button" class="btn btn-primary" style="padding:8px 14px;font-size:13px;" id="nextBtn" onclick="nextWave()">Próxima onda →</button>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const RAW_Q = <?php echo json_encode($RAW_QUESTIONS, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
const QUESTIONS = RAW_Q.map(r => ({
  id: r[0], theme: r[1], subtopic: r[2], difficulty: r[3], prompt: r[4],
  options: [{ id:'a', text:r[5] }, { id:'b', text:r[6] }, { id:'c', text:r[7] }, { id:'d', text:r[8] }],
  correctOptionId: 'a', explanation: r[9]
}));
const Q_BY_ID = Object.fromEntries(QUESTIONS.map(q => [q.id, q]));

const THEMES = {
  tech:  { id:'tech',  name:'Tecnologia',           short:'Tecnologia', accent:'#38bdf8', desc:'Redes, segurança digital, hardware, banco de dados, nuvem, IA e programação.', size:10, x:21, y:26 },
  geral: { id:'geral', name:'Conhecimentos Gerais', short:'Gerais',     accent:'#f59e0b', desc:'História do Brasil e mundial, geografia, literatura, filosofia e atualidades.', size:10, x:79, y:26 },
  mat:   { id:'mat',   name:'Matemática',           short:'Matemática', accent:'#a78bfa', desc:'Porcentagem, geometria, funções, combinatória, estatística, PA/PG e finanças.', size:10, x:22, y:74 },
  saude: { id:'saude', name:'Saúde e Bem-estar',    short:'Saúde',      accent:'#34d399', desc:'Fisiologia, SUS, nutrição, imunologia, epidemiologia, sono e saúde mental.', size:10, x:79, y:74 },
  misto: { id:'misto', name:'Desafio Misto',        short:'Misto',      accent:'#7dd3fc', desc:'Missão combinada com ondas das quatro áreas do conhecimento.', size:12, x:50, y:50 }
};
const CORE = ['tech','geral','mat','saude'];
const ALL = ['tech','geral','mat','saude','misto'];
const MIN_TIME = 5;
const MAX_TIME = 60;
const START_SHIELDS = 3;
const WAVES_PER_EVO = 4;
const ARSENAL = [
  { level:1, name:'Canhão Duplo',   short:'Nv. 1 Duplo',  color:'#38bdf8', sec:'#bae6fd' },
  { level:2, name:'Plasma Triplo',  short:'Nv. 2 Plasma', color:'#a78bfa', sec:'#38bdf8' },
  { level:3, name:'Canhão de Íons', short:'Nv. 3 Íons',   color:'#fde047', sec:'#38bdf8' }
];
const getTier = i => ARSENAL[Math.min(ARSENAL.length - 1, Math.floor(Math.max(0, i) / WAVES_PER_EVO))];
const clampSec = v => { const n = Math.round(Number(v)); return isFinite(n) ? Math.max(MIN_TIME, Math.min(MAX_TIME, n)) : 10; };

const GUEST_KEY = 'saber_space_guest_v1';
const TOK_KEY = 'saber_space_tok_v1';
const TIMER_KEY = 'saber_timer_prefs_v1';

function loadTimerPrefs() {
  try {
    const p = JSON.parse(localStorage.getItem(TIMER_KEY) || '{}');
    return { enabled: p.enabled !== false, seconds: clampSec(p.seconds == null ? 10 : p.seconds) };
  } catch { return { enabled: true, seconds: 10 }; }
}
const initTp = loadTimerPrefs();

const state = {
  view:'auth', authMode:'login', user:null, token:localStorage.getItem(TOK_KEY)||'',
  scores:{}, seenIds:[], history:[], rankings:{tech:[],geral:[],mat:[],saude:[],misto:[]},
  difficulty:'Todas', focused:'tech', rankTheme:'tech', soundOn:true,
  timerEnabled:initTp.enabled, timerSeconds:initTp.seconds,
  activeTheme:'tech', isReview:false, deck:[], idx:0, answers:[],
  score:0, streak:0, bestStreak:0, basePts:0, speedPts:0, streakPts:0,
  shields:START_SHIELDS, enemyHits:0,
  lastMissed:[], lastIds:[], timeLeft:initTp.seconds, timerId:null, prevTier:1, bannerTimer:null
};

function saveTimerPrefs() {
  try { localStorage.setItem(TIMER_KEY, JSON.stringify({ enabled: state.timerEnabled, seconds: state.timerSeconds })); } catch {}
}
function setTimerMode(on) { state.timerEnabled = !!on; saveTimerPrefs(); renderMenu(); }
function setTimerSec(sec) { state.timerSeconds = clampSec(sec); saveTimerPrefs(); renderMenu(); }

const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const speedBonus = t => state.timerEnabled ? Math.round((Math.max(0, Math.min(state.timerSeconds, t)) / Math.max(1, state.timerSeconds)) * 60) : 0;
const streakBonus = s => s <= 1 ? 0 : Math.min(60, (s - 1) * 15);
const shuffle = a => { const b = a.slice(); for (let i=b.length-1;i>0;i--){ const j=Math.floor(Math.random()*(i+1)); [b[i],b[j]]=[b[j],b[i]]; } return b; };

function planetSvg(theme, size) {
  const c = THEMES[theme].accent;
  const ring = (theme==='tech'||theme==='mat') ? '<ellipse cx="40" cy="40" rx="34" ry="11" transform="rotate(-18 40 40)" fill="none" stroke="'+c+'" stroke-width="2.5" stroke-opacity=".65"/>' : '';
  return '<svg width="'+size+'" height="'+size+'" viewBox="0 0 80 80" aria-hidden="true"><circle cx="40" cy="40" r="24" fill="'+c+'" fill-opacity=".22" stroke="'+c+'" stroke-width="2"/><circle cx="33" cy="33" r="10" fill="'+c+'" fill-opacity=".35"/>'+ring+'</svg>';
}

let audioCtx = null;
function ctxAudio() {
  if (!state.soundOn) return null;
  if (!audioCtx && (window.AudioContext || window.webkitAudioContext)) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
  if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume().catch(() => {});
  return audioCtx;
}
function tone(f1, f2, dur, type, vol, delay) {
  const ctx = ctxAudio(); if (!ctx) return;
  const now = ctx.currentTime + (delay || 0), o = ctx.createOscillator(), g = ctx.createGain();
  o.type = type || 'sine'; o.frequency.setValueAtTime(f1, now);
  if (f2 !== f1) o.frequency.exponentialRampToValueAtTime(Math.max(40, f2), now + dur);
  g.gain.setValueAtTime(vol || 0.07, now); g.gain.exponentialRampToValueAtTime(0.001, now + dur);
  o.connect(g); g.connect(ctx.destination); o.start(now); o.stop(now + dur);
}
const sfxHitOk = lv => {
  tone(lv>=3?1180:lv===2?1080:940, 200, lv>=3?0.2:0.15, 'sawtooth', 0.06, 0);
  tone(520 + lv*60, 920 + lv*60, 0.2, 'triangle', 0.075, 0.07);
};
const sfxUpgrade = () => {
  tone(392, 523, 0.14, 'triangle', 0.06, 0);
  tone(523, 659, 0.14, 'triangle', 0.06, 0.1);
  tone(659, 784, 0.16, 'sine', 0.06, 0.2);
  tone(784, 1046, 0.32, 'triangle', 0.075, 0.3);
};
const sfxShield = () => tone(190, 65, 0.28, 'sawtooth', 0.09, 0);
const sfxTick = urg => tone(urg ? 960 : 660, urg ? 960 : 660, 0.05, 'square', 0.03, 0);
function toggleSound() {
  state.soundOn = !state.soundOn;
  document.getElementById('soundBtnMenu').textContent = state.soundOn ? 'Som: Ligado' : 'Som: Mudo';
  document.getElementById('soundBtnGame').textContent = state.soundOn ? 'Som' : 'Mudo';
}

function loadGuest() {
  try {
    const d = JSON.parse(localStorage.getItem(GUEST_KEY) || '{}');
    state.scores = d.scores || {}; state.seenIds = Array.isArray(d.seenIds) ? d.seenIds : []; state.history = Array.isArray(d.history) ? d.history : [];
  } catch { state.scores = {}; state.seenIds = []; state.history = []; }
}
function saveGuest() {
  localStorage.setItem(GUEST_KEY, JSON.stringify({ scores: state.scores, seenIds: state.seenIds, history: state.history }));
}

async function api(action, body) {
  const payload = Object.assign({ user: state.user || '', token: state.token || '' }, body || {});
  const res = await fetch('?api=' + encodeURIComponent(action), {
    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload)
  });
  return res.json();
}
async function refreshState() {
  try {
    const res = await api('state');
    if (res.ok) {
      state.rankings = res.r || state.rankings;
      if (res.auth && res.user && res.profile) {
        state.user = res.user; state.scores = res.profile.scores || {}; state.seenIds = res.profile.seenIds || []; state.history = res.profile.history || [];
        updateHeader(); if (state.view === 'rank') renderRank(); return true;
      }
    }
  } catch {}
  return false;
}
function updateHeader() {
  document.getElementById('authActionBtn').textContent = state.user ? 'Sair (' + state.user + ')' : 'Entrar';
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.toggle('active', b.dataset.nav === state.view));
}
function go(view) {
  stopTimer();
  state.view = view;
  ['auth','menu','game','result','rank','history'].forEach(v => document.getElementById('view-' + v).classList.toggle('hidden', v !== view));
  updateHeader();
  if (view === 'menu') renderMenu();
  if (view === 'rank') { renderRank(); refreshState(); }
  if (view === 'history') renderHistory();
  window.scrollTo({ top: 0, behavior: 'auto' });
}

function setAuthMode(m) {
  state.authMode = m;
  document.getElementById('tabLogin').classList.toggle('active', m === 'login');
  document.getElementById('tabRegister').classList.toggle('active', m === 'register');
  document.getElementById('authTitle').textContent = m === 'login' ? 'Acessar estação' : 'Criar conta';
  document.getElementById('authSubmitBtn').textContent = m === 'login' ? 'Entrar no jogo' : 'Criar conta e decolar';
  document.getElementById('authErr').textContent = '';
}
async function submitAuth(e) {
  e.preventDefault();
  const u = document.getElementById('inUser').value.trim().toLowerCase();
  const p = document.getElementById('inPass').value;
  const errEl = document.getElementById('authErr'); errEl.textContent = '';
  if (!/^[a-z0-9_.-]{3,20}$/.test(u)) { errEl.textContent = 'Use de 3 a 20 caracteres (letras, números, _, . ou -).'; return; }
  if (p.length < 4 || p.length > 72) { errEl.textContent = 'A senha precisa ter entre 4 e 72 caracteres.'; return; }
  try {
    const res = await api(state.authMode, { user: u, pass: p });
    if (!res.ok) { errEl.textContent = res.error || 'Erro ao acessar.'; return; }
    state.user = res.user;
    if (res.token) { state.token = res.token; localStorage.setItem(TOK_KEY, res.token); }
    state.rankings = res.r || state.rankings;
    state.scores = (res.profile && res.profile.scores) || {};
    state.seenIds = (res.profile && res.profile.seenIds) || [];
    state.history = (res.profile && res.profile.history) || [];
    document.getElementById('inPass').value = '';
    go('menu');
  } catch { errEl.textContent = 'Erro de conexão com o servidor.'; }
}
function continueGuest() { loadGuest(); go('menu'); }
async function handleHeaderAuth() {
  if (!state.user) { go('auth'); return; }
  try { await api('logout'); } catch {}
  state.user = null; state.token = ''; localStorage.removeItem(TOK_KEY);
  loadGuest(); go('auth');
}

function countUnseen(theme) {
  const seen = new Set(state.seenIds);
  const pool = QUESTIONS.filter(q => (theme==='misto'||q.theme===theme) && (state.difficulty==='Todas'||q.difficulty===state.difficulty));
  return { total: pool.length, unseen: pool.filter(q => !seen.has(q.id)).length };
}
function buildDeck(theme) {
  const seen = new Set(state.seenIds), size = THEMES[theme].size;
  let pool = QUESTIONS.filter(q => (theme==='misto'||q.theme===theme) && (state.difficulty==='Todas'||q.difficulty===state.difficulty));
  if (pool.length < size) pool = QUESTIONS.filter(q => theme==='misto'||q.theme===theme);
  const picked = shuffle(pool.filter(q => !seen.has(q.id)))
    .concat(shuffle(pool.filter(q => seen.has(q.id) && !state.lastIds.includes(q.id))))
    .concat(shuffle(pool.filter(q => seen.has(q.id) && state.lastIds.includes(q.id))))
    .slice(0, size);
  return picked.map(item => ({ item, shuffled: shuffle(item.options) }));
}
function renderMenu() {
  const modeTxt = state.timerEnabled ? state.timerSeconds + 's por onda' : 'Sem tempo';
  document.getElementById('menuSubtitle').textContent = (state.user ? 'Comandante ' + state.user : 'Modo visitante') + ' · ' + modeTxt + ' · Arsenal evolui a cada 4 ondas';
  document.getElementById('diffGroup').innerHTML = ['Todas','Fácil','Médio','Difícil'].map(d =>
    '<button type="button" class="diff-btn '+(state.difficulty===d?'active':'')+'" onclick="state.difficulty=\''+d+'\';renderMenu()">'+d+'</button>'
  ).join('');
  document.getElementById('timerOnBtn').classList.toggle('active', state.timerEnabled);
  document.getElementById('timerOffBtn').classList.toggle('active', !state.timerEnabled);
  document.getElementById('timerPicker').classList.toggle('hidden', !state.timerEnabled);
  document.getElementById('timerSummary').textContent = state.timerEnabled ? state.timerSeconds + 's' : 'Livre';
  document.getElementById('customSecInput').value = state.timerSeconds;
  document.querySelectorAll('#timerPicker .preset-btn').forEach(b => b.classList.toggle('active', Number(b.dataset.sec) === state.timerSeconds));

  document.getElementById('planetLayer').innerHTML = ALL.map((id, i) => {
    const t = THEMES[id], cnt = countUnseen(id);
    const lbl = id === 'misto' ? '12 ondas' : (cnt.unseen === 0 ? 'Completo' : cnt.unseen + ' inéditas');
    return '<button type="button" class="planet-node '+(state.focused===id?'focused':'')+'" style="left:'+t.x+'%;top:'+t.y+'%;--accent:'+t.accent+';animation-delay:'+(i*0.6)+'s" onmouseenter="state.focused=\''+id+'\';renderConsole()" onfocus="state.focused=\''+id+'\';renderConsole()" onclick="startMission(\''+id+'\')"><span class="planet-ring">'+planetSvg(id, id==='misto'?84:70)+'</span><span style="font-size:13px;font-weight:600;white-space:nowrap;">'+t.short+'</span><span class="mono" style="font-size:11px;color:var(--text-secondary);">'+lbl+'</span></button>';
  }).join('');
  renderConsole();
}
function renderConsole() {
  const id = state.focused, t = THEMES[id], cnt = countUnseen(id);
  const seen = cnt.total - cnt.unseen, pct = cnt.total ? Math.round(seen / cnt.total * 100) : 0;
  document.getElementById('consoleRec').textContent = 'Recorde ' + (state.scores[id] || 0) + ' pts';
  document.getElementById('consoleRec').style.color = t.accent;
  document.getElementById('consoleGlyph').innerHTML = planetSvg(id, 58);
  document.getElementById('consoleTitle').textContent = t.name;
  document.getElementById('consoleMeta').textContent = t.size + ' ondas · ' + (state.timerEnabled ? state.timerSeconds + 's cada' : 'Sem tempo') + ' · 3 escudos';
  document.getElementById('consoleDesc').textContent = t.desc;
  document.getElementById('consoleSeen').textContent = seen + '/' + cnt.total + ' (' + pct + '%)';
  document.getElementById('consoleBar').style.width = Math.max(3, pct) + '%';
  document.getElementById('consoleBar').style.background = t.accent;
  document.getElementById('consoleUnseen').textContent = cnt.unseen === 0 ? 'Ciclo completo' : cnt.unseen + ' inéditas disponíveis';
  document.getElementById('consoleReset').classList.toggle('hidden', seen === 0);
  document.getElementById('launchBtn').textContent = 'Lançar missão em ' + t.short;
  const rb = document.getElementById('reviewBtnMenu');
  rb.classList.toggle('hidden', state.lastMissed.length === 0);
  rb.textContent = 'Revisar ' + state.lastMissed.length + (state.lastMissed.length===1?' erro':' erros') + ' da última missão';
}
async function resetThemeCycle(th) {
  const target = th || state.focused;
  if (state.user) {
    try { const res = await api('reset', { theme: target }); if (res.ok && res.profile) state.seenIds = res.profile.seenIds || []; } catch {}
  } else {
    state.seenIds = (target==='all'||target==='misto') ? [] : state.seenIds.filter(id => Q_BY_ID[id] && Q_BY_ID[id].theme !== target);
    saveGuest();
  }
  if (state.view === 'menu') renderMenu();
  if (state.view === 'history') renderHistory();
}

function startMission(theme, customDeck, review) {
  const deck = customDeck || buildDeck(theme); if (!deck.length) return;
  state.activeTheme = theme; state.isReview = !!review; state.deck = deck; state.idx = 0; state.answers = [];
  state.score = 0; state.streak = 0; state.bestStreak = 0; state.basePts = 0; state.speedPts = 0; state.streakPts = 0;
  state.shields = START_SHIELDS; state.enemyHits = 0; state.prevTier = 1;
  document.getElementById('upgradeBanner').classList.add('hidden');
  go('game');
  loadWave();
}
function startReview() {
  const items = state.lastMissed.map(id => Q_BY_ID[id]).filter(Boolean); if (!items.length) return;
  startMission(state.activeTheme, items.map(item => ({ item, shuffled: shuffle(item.options) })), true);
}

// FULLSCREEN CANVAS WORLD (piloting with mouse only; NO firing on click!)
const world = {
  shipX:0.5, shipY:0.52, targetX:0.5, targetY:0.52, vx:0, dodge:0, flash:0, upgradeGlow:0, iFrames:0, shake:0,
  enemyX:0.5, enemyY:0.15, enemyAlive:true, enemyType:0, phase:0, fireCd:1.05, chargeGlow:0, dronePhase:0,
  shots:[], waves:[], debris:[], texts:[],
  stars:Array.from({length:110}, () => ({ x:Math.random(), y:Math.random(), s:0.05+Math.random()*0.28, r:0.8+Math.random()*2.2, a:0.25+Math.random()*0.65 }))
};
let lastMs = performance.now();
window.addEventListener('pointermove', e => {
  if (state.view !== 'game') return;
  world.targetX = Math.max(0.08, Math.min(0.92, e.clientX / Math.max(1, window.innerWidth)));
  world.targetY = Math.max(0.24, Math.min(0.60, e.clientY / Math.max(1, window.innerHeight)));
});

function loopArena(now) {
  const dt = Math.min(0.05, (now - lastMs) / 1000); lastMs = now;
  if (state.view === 'game') {
    const cv = document.getElementById('arena'), cw = window.innerWidth, ch = window.innerHeight;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    if (cv.width !== Math.floor(cw * dpr) || cv.height !== Math.floor(ch * dpr)) { cv.width = Math.floor(cw * dpr); cv.height = Math.floor(ch * dpr); }
    const ctx = cv.getContext('2d'); ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const prevX = world.shipX;
    world.shipX += (world.targetX - world.shipX) * Math.min(1, dt * (world.dodge > 0 ? 18 : 11));
    world.shipY += (world.targetY - world.shipY) * Math.min(1, dt * 9);
    world.vx = (world.shipX - prevX) / Math.max(0.001, dt);
    world.dronePhase += dt * 4;
    if (world.dodge > 0) world.dodge = Math.max(0, world.dodge - dt);
    if (world.flash > 0) world.flash = Math.max(0, world.flash - dt * 1.9);
    if (world.upgradeGlow > 0) world.upgradeGlow = Math.max(0, world.upgradeGlow - dt * 1.1);
    if (world.iFrames > 0) world.iFrames = Math.max(0, world.iFrames - dt);
    if (world.shake > 0) world.shake = Math.max(0, world.shake - dt * 30);

    const curEntry = state.deck[state.idx];
    const waveLocked = curEntry && state.answers.some(a => a.questionId === curEntry.item.id);
    const limitSec = Math.max(1, state.timerSeconds);
    const elapsedRatio = state.timerEnabled ? Math.max(0, Math.min(1, 1 - state.timeLeft / limitSec)) : 0;

    world.phase += dt * 1.45;
    if (world.enemyAlive) {
      world.enemyX = Math.max(0.16, Math.min(0.84, world.enemyX + Math.sin(world.phase) * dt * 0.09));
      const targetEY = state.timerEnabled ? (0.14 + elapsedRatio * 0.28) : (0.17 + Math.sin(world.phase * 0.6) * 0.04);
      world.enemyY += (targetEY - world.enemyY) * Math.min(1, dt * 6);
    }

    const sx = world.shipX * cw, sy = world.shipY * ch, ex = world.enemyX * cw, ey = world.enemyY * ch;
    if (world.enemyAlive && !waveLocked && state.shields > 0) {
      world.fireCd -= dt;
      world.chargeGlow = world.fireCd <= 0.42 ? Math.max(0, 1 - world.fireCd / 0.42) : 0;
      if (world.fireCd <= 0) {
        const ang = Math.atan2(sy - (ey + 22), sx - ex);
        const bSpd = state.timerEnabled ? 330 + elapsedRatio * 75 : 350;
        world.shots.push({ x:ex, y:ey+22, vx:Math.cos(ang)*bSpd, vy:Math.sin(ang)*bSpd, color:'#fb7185', width:5, enemy:true });
        world.fireCd = state.timerEnabled ? Math.max(0.95, 1.55 - elapsedRatio * 0.55) : 1.5;
        world.chargeGlow = 0;
      }
    } else {
      world.chargeGlow = 0;
    }

    ctx.save();
    if (world.shake > 0.2) ctx.translate((Math.random()-0.5)*world.shake, (Math.random()-0.5)*world.shake);
    const bg = ctx.createLinearGradient(0,0,0,ch); bg.addColorStop(0,'#030612'); bg.addColorStop(0.55,'#070f24'); bg.addColorStop(1,'#040917');
    ctx.fillStyle = bg; ctx.fillRect(0,0,cw,ch);

    ctx.strokeStyle = 'rgba(56,189,248,0.06)';
    for (let gx = cw * 0.166; gx < cw; gx += cw * 0.166) { ctx.beginPath(); ctx.moveTo(gx,0); ctx.lineTo(gx,ch); ctx.stroke(); }
    for (const st of world.stars) {
      st.y += st.s * dt; if (st.y > 1.04) { st.y = -0.04; st.x = Math.random(); }
      ctx.globalAlpha = st.a; ctx.fillStyle = '#dcebff'; ctx.beginPath(); ctx.arc(st.x*cw, st.y*ch, st.r, 0, Math.PI*2); ctx.fill();
    }
    ctx.globalAlpha = 1;
    if (world.flash > 0.05) { ctx.fillStyle = 'rgba(244,63,94,'+(world.flash*0.24)+')'; ctx.fillRect(0,0,cw,ch); }

    world.waves = world.waves.filter(wv => {
      wv.life -= dt * 2.2; if (wv.life <= 0) return false;
      wv.radius += (wv.maxRadius - wv.radius) * Math.min(1, dt * 8);
      ctx.save(); ctx.globalAlpha = wv.life; ctx.strokeStyle = wv.color; ctx.lineWidth = 3 * wv.life;
      ctx.beginPath(); ctx.arc(wv.x, wv.y, wv.radius, 0, Math.PI*2); ctx.stroke(); ctx.restore();
      return true;
    });

    if (world.enemyAlive) {
      const urg = state.timerEnabled && state.timeLeft <= 3.5;
      ctx.save(); ctx.translate(ex, ey);
      ctx.strokeStyle = (urg || world.chargeGlow > 0.35) ? 'rgba(251,113,133,0.92)' : 'rgba(56,189,248,0.65)'; ctx.lineWidth = 1.5;
      ctx.setLineDash([8,8]); ctx.beginPath(); ctx.arc(0,0,38,0,Math.PI*2); ctx.stroke(); ctx.setLineDash([]);
      if (world.enemyType === 0) {
        ctx.fillStyle = urg ? '#4c1121' : '#1b1a3a'; ctx.strokeStyle = urg ? '#fb7185' : THEMES[state.activeTheme].accent; ctx.lineWidth = 2;
        ctx.beginPath(); ctx.moveTo(0,26); ctx.lineTo(15,5); ctx.lineTo(30,-13); ctx.lineTo(12,-9); ctx.lineTo(0,-21); ctx.lineTo(-12,-9); ctx.lineTo(-30,-13); ctx.lineTo(-15,5); ctx.closePath(); ctx.fill(); ctx.stroke();
        ctx.fillStyle = urg ? '#fb7185' : '#fde047'; ctx.beginPath(); ctx.arc(0,3,6,0,Math.PI*2); ctx.fill();
      } else {
        ctx.fillStyle = '#25293d'; ctx.strokeStyle = urg ? '#fb7185' : '#94a3b8'; ctx.lineWidth = 2;
        ctx.beginPath(); ctx.moveTo(-25,-7); ctx.lineTo(-12,-25); ctx.lineTo(14,-22); ctx.lineTo(27,-5); ctx.lineTo(20,18); ctx.lineTo(-4,25); ctx.lineTo(-22,13); ctx.closePath(); ctx.fill(); ctx.stroke();
      }
      if (world.chargeGlow > 0.04) {
        const cg = world.chargeGlow, r = 10 + cg * 14;
        const gr = ctx.createRadialGradient(0,20,1,0,20,r);
        gr.addColorStop(0,'rgba(255,228,230,'+(0.95*cg)+')');
        gr.addColorStop(0.45,'rgba(251,113,133,'+(0.75*cg)+')');
        gr.addColorStop(1,'rgba(251,113,133,0)');
        ctx.fillStyle = gr; ctx.beginPath(); ctx.arc(0,20,r,0,Math.PI*2); ctx.fill();
      }
      ctx.restore();
    }

    world.shots = world.shots.filter(sh => {
      sh.x += sh.vx * dt; sh.y += sh.vy * dt;
      if (sh.enemy && !waveLocked && world.iFrames <= 0 && state.shields > 0) {
        if (Math.hypot(sh.x - sx, sh.y - sy) < 22) {
          world.iFrames = 1.15; world.flash = 0.9; world.shake = 12;
          world.waves.push({ x:sx, y:sy, radius:14, maxRadius:82, color:'#fb7185', life:1 });
          for (let i=0;i<18;i++){
            const a=Math.random()*Math.PI*2, sp=60+Math.random()*170;
            world.debris.push({ x:sx, y:sy, vx:Math.cos(a)*sp, vy:Math.sin(a)*sp, r:2+Math.random()*3.2, color:i%2?'#fb7185':'#fecdd3', life:1, max:0.32+Math.random()*0.28 });
          }
          world.texts.push({ x:sx, y:Math.max(92,sy-40), vy:-44, text:'-1 ESCUDO', color:'#fda4af', life:1, size:15 });
          onEnemyBoltHit();
          return false;
        }
      }
      ctx.save();
      if (sh.enemy) {
        ctx.strokeStyle = 'rgba(251,113,133,0.45)'; ctx.lineWidth = sh.width + 6; ctx.lineCap = 'round';
        ctx.beginPath(); ctx.moveTo(sh.x, sh.y); ctx.lineTo(sh.x - sh.vx*0.045, sh.y - sh.vy*0.045); ctx.stroke();
        ctx.fillStyle = '#ffe4e6'; ctx.beginPath(); ctx.arc(sh.x, sh.y, 4.2, 0, Math.PI*2); ctx.fill();
      }
      ctx.strokeStyle = sh.color; ctx.lineWidth = sh.width; ctx.lineCap = 'round';
      ctx.beginPath(); ctx.moveTo(sh.x, sh.y); ctx.lineTo(sh.x - sh.vx*(sh.enemy?0.04:0.032), sh.y - sh.vy*(sh.enemy?0.04:0.032)); ctx.stroke();
      ctx.restore();
      return sh.y > -60 && sh.y < ch + 60 && sh.x > -60 && sh.x < cw + 60;
    });

    const tier = getTier(state.idx);
    const tilt = Math.max(-0.42, Math.min(0.42, world.vx * 0.25));
    const blink = (world.iFrames > 0 && Math.floor(world.iFrames * 14) % 2 === 0) ? 0.52 : 1;
    ctx.save(); ctx.globalAlpha = blink; ctx.translate(sx, sy); ctx.rotate(tilt);
    const fl = 16 + Math.random() * (10 + tier.level * 4);
    const fg = ctx.createLinearGradient(0,14,0,14+fl); fg.addColorStop(0,tier.sec); fg.addColorStop(0.5,tier.color); fg.addColorStop(1,'transparent');
    ctx.fillStyle = fg; ctx.beginPath(); ctx.moveTo(-7,15); ctx.lineTo(0,15+fl); ctx.lineTo(7,15); ctx.closePath(); ctx.fill();
    if (tier.level >= 2) {
      [-16,16].forEach(sd => { ctx.beginPath(); ctx.moveTo(sd-3.5,13); ctx.lineTo(sd,13+fl*0.72); ctx.lineTo(sd+3.5,13); ctx.closePath(); ctx.fill(); });
    }
    if (tier.level >= 3) {
      const hv = Math.sin(world.dronePhase) * 4;
      [-42,42].forEach(sd => {
        ctx.save(); ctx.translate(sd, 2 + hv * (sd>0?1:-1));
        ctx.fillStyle='#182b4d'; ctx.strokeStyle=tier.color; ctx.lineWidth=1.6;
        ctx.beginPath(); ctx.moveTo(0,-10); ctx.lineTo(7,4); ctx.lineTo(0,9); ctx.lineTo(-7,4); ctx.closePath(); ctx.fill(); ctx.stroke();
        ctx.fillStyle=tier.sec; ctx.beginPath(); ctx.arc(0,0,2.5,0,Math.PI*2); ctx.fill(); ctx.restore();
      });
    }
    const ws = tier.level===1 ? 26 : tier.level===2 ? 32 : 35;
    ctx.fillStyle='#0f2344'; ctx.strokeStyle=tier.color; ctx.lineWidth=tier.level>=2?2.1:1.7;
    ctx.beginPath(); ctx.moveTo(0,-26); ctx.lineTo(11,-5); ctx.lineTo(ws,14); ctx.lineTo(10,12); ctx.lineTo(6,18); ctx.lineTo(-6,18); ctx.lineTo(-10,12); ctx.lineTo(-ws,14); ctx.lineTo(-11,-5); ctx.closePath(); ctx.fill(); ctx.stroke();
    if (tier.level >= 2) { ctx.fillStyle=tier.color; ctx.fillRect(-21.5,-6,5,16); ctx.fillRect(16.5,-6,5,16); }
    ctx.fillStyle='#e0f2fe'; ctx.beginPath(); ctx.moveTo(0,-23); ctx.lineTo(6,2); ctx.lineTo(0,12); ctx.lineTo(-6,2); ctx.closePath(); ctx.fill();
    ctx.fillStyle='#0284c7'; ctx.beginPath(); ctx.ellipse(0,-4,3.6,6.8,0,0,Math.PI*2); ctx.fill();
    if (world.upgradeGlow > 0.05) {
      ctx.save(); ctx.globalAlpha = Math.min(1, world.upgradeGlow); ctx.strokeStyle = tier.color; ctx.lineWidth = 3.5;
      ctx.beginPath(); ctx.arc(0,0,42+(1.6-world.upgradeGlow)*14,0,Math.PI*2); ctx.stroke(); ctx.restore();
    }
    ctx.strokeStyle = world.flash > 0 ? 'rgba(251,113,133,'+(0.45+world.flash*0.55)+')' : (tier.level>=3?'rgba(253,224,71,0.34)':'rgba(56,189,248,0.28)');
    ctx.lineWidth = world.flash > 0 ? 3.2 : 1.5; ctx.beginPath(); ctx.arc(0,0,tier.level>=3?38:34,0,Math.PI*2); ctx.stroke();
    ctx.restore();

    world.debris = world.debris.filter(d => {
      d.x+=d.vx*dt; d.y+=d.vy*dt; d.life-=dt/d.max; if(d.life<=0) return false;
      ctx.globalAlpha=d.life; ctx.fillStyle=d.color; ctx.beginPath(); ctx.arc(d.x,d.y,d.r*d.life,0,Math.PI*2); ctx.fill(); return true;
    });
    ctx.globalAlpha = 1;
    world.texts = world.texts.filter(ft => {
      ft.y+=ft.vy*dt; ft.life-=dt*1.1; if(ft.life<=0) return false;
      ctx.globalAlpha=ft.life; ctx.font='700 '+ft.size+'px "IBM Plex Mono",monospace'; ctx.textAlign='center';
      ctx.fillStyle=ft.color; ctx.fillText(ft.text, ft.x, ft.y); return true;
    });
    ctx.globalAlpha = 1;
    ctx.restore();
  }
  requestAnimationFrame(loopArena);
}

function stopTimer() { if (state.timerId) { clearInterval(state.timerId); state.timerId = null; } }
function updateHud() {
  const tier = getTier(state.idx);
  const badge = document.getElementById('hudArsenal');
  badge.style.color = tier.color;
  let pips = '';
  if (tier.level < 3) {
    const prog = state.idx % WAVES_PER_EVO;
    for (let i=0;i<WAVES_PER_EVO;i++) pips += '<span class="pip" style="background:'+(i<prog?tier.color:'#233152')+'"></span>';
    pips = ' <span style="display:inline-flex;gap:2px;margin-left:3px;">'+pips+'</span>';
  }
  badge.innerHTML = '⚡ ' + tier.short + pips;

  let sh = '';
  for (let i=0;i<START_SHIELDS;i++) sh += '<svg width="15" height="15" viewBox="0 0 24 24" fill="'+(i<state.shields?'rgba(56,189,248,.25)':'none')+'" stroke="'+(i<state.shields?'#38bdf8':'#334168')+'" stroke-width="2"><path d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z"/></svg>';
  document.getElementById('hudShields').innerHTML = sh;
  document.getElementById('hudScore').textContent = state.score + ' pts';
  document.getElementById('hudWave').textContent = 'Onda '+(state.idx+1)+'/'+state.deck.length+(state.streak>=2?' · '+state.streak+'x':'');
}

function onEnemyBoltHit() {
  state.enemyHits = Math.min(START_SHIELDS, state.enemyHits + 1);
  state.shields = Math.max(0, state.shields - 1);
  sfxShield();
  updateHud();
  if (state.shields <= 0) {
    stopTimer();
    document.getElementById('hudTimer').textContent = 'SEM ESCUDOS';
    document.getElementById('hudTimer').style.color = '#fb7185';
    document.getElementById('timerFill').style.width = '0%';
    document.getElementById('timerFill').style.background = '#fb7185';
    document.querySelectorAll('#qOpts .opt').forEach(b => { b.disabled = true; b.classList.add('dim'); });
    document.getElementById('defeatBanner').classList.remove('hidden');
  }
}

function loadWave() {
  stopTimer();
  const entry = state.deck[state.idx]; if (!entry) return;
  const tier = getTier(state.idx);
  if (tier.level > state.prevTier) {
    state.prevTier = tier.level;
    sfxUpgrade();
    world.upgradeGlow = 1.6;
    world.waves.push({ x:world.shipX*window.innerWidth, y:world.shipY*window.innerHeight, radius:18, maxRadius:150, color:tier.color, life:1 });
    const bn = document.getElementById('upgradeBanner');
    bn.textContent = '⚡ Arsenal evoluído · Nível ' + tier.level + ': ' + tier.name;
    bn.style.borderColor = tier.color; bn.style.color = tier.color; bn.classList.remove('hidden');
    if (state.bannerTimer) clearTimeout(state.bannerTimer);
    state.bannerTimer = setTimeout(() => bn.classList.add('hidden'), 2800);
  }

  state.timeLeft = state.timerSeconds;
  world.enemyAlive = true; world.enemyX = 0.24 + Math.random()*0.52; world.enemyY = 0.13; world.enemyType = state.idx % 2;
  world.fireCd = 1.05; world.chargeGlow = 0; world.iFrames = 0; world.dodge = 0; world.flash = 0; world.shots = [];
  updateHud();
  document.getElementById('hudTimer').textContent = state.timerEnabled ? state.timerSeconds.toFixed(1) + 's' : 'Livre';
  document.getElementById('hudTimer').style.color = '#7dd3fc';
  document.getElementById('timerFill').style.width = '100%';
  document.getElementById('timerFill').style.background = tier.color;

  const t = THEMES[entry.item.theme];
  document.getElementById('qMeta').textContent = (state.isReview?'Revisão · ':'')+t.name+' · '+entry.item.subtopic+' · '+entry.item.difficulty;
  document.getElementById('qPrompt').textContent = entry.item.prompt;
  document.getElementById('qExplain').classList.add('hidden');
  document.getElementById('defeatBanner').classList.add('hidden');
  document.getElementById('qOpts').innerHTML = entry.shuffled.map((opt, i) =>
    '<button type="button" class="opt" data-oid="'+opt.id+'" onclick="answerWave(\''+opt.id+'\',false)"><span class="opt-key">'+(i+1)+'</span><span>'+esc(opt.text)+'</span></button>'
  ).join('');

  if (!state.timerEnabled) return;
  const startMs = performance.now(); let lastSec = state.timerSeconds;
  const urgAt = Math.min(3, state.timerSeconds * 0.3), warnAt = Math.min(5.5, state.timerSeconds * 0.55);
  state.timerId = setInterval(() => {
    const left = Math.max(0, state.timerSeconds - (performance.now() - startMs) / 1000);
    state.timeLeft = left;
    const urg = left <= urgAt, warn = !urg && left <= warnAt;
    document.getElementById('hudTimer').textContent = left.toFixed(1) + 's';
    document.getElementById('hudTimer').style.color = urg ? '#fb7185' : warn ? '#f59e0b' : '#7dd3fc';
    document.getElementById('timerFill').style.width = (left / Math.max(1, state.timerSeconds) * 100) + '%';
    document.getElementById('timerFill').style.background = urg ? '#fb7185' : warn ? '#f59e0b' : tier.color;
    const w = Math.ceil(left);
    if (w < lastSec && w > 0 && w <= 3) { lastSec = w; sfxTick(w <= 2); }
    if (left <= 0) { stopTimer(); answerWave('', true); }
  }, 50);
}

function answerWave(optId, timedOut) {
  const entry = state.deck[state.idx]; if (!entry || state.shields <= 0) return;
  if (state.answers.some(a => a.questionId === entry.item.id)) return;
  stopTimer();

  const tier = getTier(state.idx);
  const tl = (!state.timerEnabled || timedOut) ? 0 : Math.max(0, Math.min(state.timerSeconds, state.timeLeft));
  const ok = !timedOut && optId === 'a' && (!state.timerEnabled || tl > 0);
  let sb = 0, stb = 0;
  if (ok) {
    state.streak++; state.bestStreak = Math.max(state.bestStreak, state.streak);
    sb = speedBonus(tl); stb = streakBonus(state.streak);
    state.basePts += 100; state.speedPts += sb; state.streakPts += stb; state.score += 100 + sb + stb;
    sfxHitOk(tier.level);
  } else {
    state.streak = 0; state.shields = Math.max(0, state.shields - 1); sfxShield();
  }
  state.answers.push({ questionId: entry.item.id, selectedOptionId: optId, correct: ok, timeLeftSec: tl, timedOut: !!timedOut });

  const cw = window.innerWidth, ch = window.innerHeight;
  const sx = world.shipX*cw, sy = world.shipY*ch, ex = world.enemyX*cw, ey = world.enemyY*ch;
  if (ok) {
    world.shots = world.shots.filter(s => !s.enemy); world.chargeGlow = 0;
    const dir = sx > cw*0.5 ? -1 : 1;
    world.dodge = 0.45; world.targetX = Math.max(0.14, Math.min(0.86, world.shipX + dir * 0.17));
    const ang = Math.atan2(ey - sy, ex - sx), spd = 1350;
    if (tier.level === 1) {
      [-11,11].forEach(o => world.shots.push({ x:sx+o, y:sy-20, vx:Math.cos(ang)*spd, vy:Math.sin(ang)*spd, color:tier.color, width:4 }));
    } else if (tier.level === 2) {
      [-0.14,0,0.14].forEach(sp => world.shots.push({ x:sx, y:sy-22, vx:Math.cos(ang+sp)*spd, vy:Math.sin(ang+sp)*spd, color:sp===0?tier.sec:tier.color, width:5.5 }));
    } else {
      [-42,-16,0,16,42].forEach((o,i) => {
        const a2 = Math.atan2(ey - sy, ex - (sx+o));
        world.shots.push({ x:sx+o, y:sy-(i===0||i===4?8:22), vx:Math.cos(a2)*(spd+120), vy:Math.sin(a2)*(spd+120), color:i%2===0?tier.color:tier.sec, width:i===2?7:5 });
      });
    }
    world.enemyAlive = false; world.shake = 6 + tier.level * 3;
    world.waves.push({ x:ex, y:ey, radius:14, maxRadius:75+tier.level*38, color:tier.color, life:1 });
    for (let i=0;i<26+tier.level*12;i++){
      const a=Math.random()*Math.PI*2, sp=80+Math.random()*(240+tier.level*60);
      world.debris.push({ x:ex, y:ey, vx:Math.cos(a)*sp, vy:Math.sin(a)*sp, r:2.2+Math.random()*(3.5+tier.level*0.8), color:i%3===0?tier.color:i%3===1?'#fde047':'#34d399', life:1, max:0.45+Math.random()*0.5 });
    }
    world.texts.push({ x:ex, y:Math.max(88,ey-14), vy:-50, text:'+'+(100+sb+stb)+' PTS', color:'#6ee7b7', life:1, size:16+tier.level });
  } else {
    world.chargeGlow = 0;
    world.shots.push({ x:ex, y:ey+20, vx:(sx-ex)*5.2, vy:(sy-ey)*5.2, color:'#fb7185', width:5, enemy:true });
    world.flash = 0.95; world.shake = 14;
    world.waves.push({ x:sx, y:sy, radius:18, maxRadius:96, color:'#fb7185', life:1 });
    for (let i=0;i<24;i++){
      const a=Math.random()*Math.PI*2, sp=70+Math.random()*190;
      world.debris.push({ x:sx, y:sy, vx:Math.cos(a)*sp, vy:Math.sin(a)*sp, r:2+Math.random()*3.5, color:i%2?'#fb7185':'#fda4af', life:1, max:0.38+Math.random()*0.35 });
    }
    world.texts.push({ x:sx, y:Math.max(92,sy-42), vy:-42, text:timedOut?'TEMPO ESGOTADO!':'ESCUDO ATINGIDO!', color:'#fda4af', life:1, size:15 });
  }

  updateHud();
  document.getElementById('hudTimer').textContent = ok ? 'ALVO DESTRUÍDO' : 'IMPACTO';
  document.getElementById('timerFill').style.width = ok ? '100%' : '0%';
  document.getElementById('timerFill').style.background = ok ? '#34d399' : '#fb7185';
  document.querySelectorAll('#qOpts .opt').forEach(btn => {
    btn.disabled = true; const oid = btn.dataset.oid;
    if (oid === 'a') btn.classList.add('right');
    else if (oid === optId) btn.classList.add('wrong');
    else btn.classList.add('dim');
  });
  const exTitle = document.getElementById('explainTitle');
  exTitle.style.color = ok ? '#6ee7b7' : '#fda4af';
  const bonusStr = '+100' + (state.timerEnabled ? ' · +'+sb+' vel.' : '') + (stb ? ' · +'+stb+' combo' : '');
  exTitle.textContent = ok ? 'Disparo '+tier.name+' certeiro! ('+bonusStr+')' : (timedOut?'Tempo esgotado — escudo atingido!':'Resposta incorreta — escudo atingido!');
  document.getElementById('explainBody').textContent = entry.item.explanation;
  document.getElementById('nextBtn').textContent = (state.shields<=0 || state.idx+1>=state.deck.length) ? 'Ver relatório →' : 'Próxima onda →';
  document.getElementById('qExplain').classList.remove('hidden');
}

function nextWave() {
  if (state.shields <= 0 || state.idx + 1 >= state.deck.length) finishMission();
  else { state.idx++; loadWave(); }
}

async function finishMission() {
  const hits = state.answers.filter(a => a.correct).length, total = state.answers.length, defeated = state.shields <= 0;
  const totalPts = state.basePts + state.speedPts + state.streakPts;
  state.lastIds = state.answers.map(a => a.questionId);
  state.lastMissed = state.answers.filter(a => !a.correct).map(a => a.questionId);
  let b = { basePoints:state.basePts, speedBonus:state.speedPts, streakBonus:state.streakPts, totalPoints:totalPts, hits, total, bestStreak:state.bestStreak, shieldsLeft:state.shields, defeated };
  let msg = '';
  go('result'); renderResult(b, 'Salvando resultado...');
  if (state.user) {
    try {
      const res = await api('score', { theme:state.activeTheme, isReview:state.isReview, timerEnabled:state.timerEnabled, timerSeconds:state.timerSeconds, enemyHits:state.enemyHits, answers:state.answers.map(a => ({ id:a.questionId, selectedOptionId:a.selectedOptionId, timeLeftSec:a.timeLeftSec })) });
      if (res.ok && res.breakdown) {
        b = res.breakdown; state.rankings = res.r || state.rankings;
        if (res.profile) { state.scores = res.profile.scores||{}; state.seenIds = res.profile.seenIds||[]; state.history = res.profile.history||[]; }
        msg = state.isReview ? 'Revisão concluída.' : ((res.isNewRecord?'Novo recorde pessoal!':'Seu recorde: '+(state.scores[state.activeTheme]||0)+' pts') + (res.rankPosition?' · Posição #'+res.rankPosition+' no Top 10.':''));
      } else msg = res.error || 'Erro ao salvar.';
    } catch { msg = 'Erro de conexão ao salvar.'; }
  } else {
    state.seenIds = Array.from(new Set(state.seenIds.concat(state.lastIds)));
    if (!state.isReview && totalPts > (state.scores[state.activeTheme]||0)) state.scores[state.activeTheme] = totalPts;
    state.history.unshift({ id:String(Date.now()), theme:state.activeTheme, date:new Date().toISOString(), score:totalPts, hits, total, bestStreak:state.bestStreak, isReview:state.isReview, defeated });
    state.history = state.history.slice(0,30); saveGuest();
    msg = 'Pontuação salva neste navegador. Entre ou crie uma conta para entrar no Top 10.';
  }
  renderResult(b, msg);
}

function renderResult(b, msg) {
  const t = THEMES[state.activeTheme], acc = b.total ? Math.round(b.hits/b.total*100) : 0;
  document.getElementById('resGlyph').innerHTML = planetSvg(state.activeTheme, 74);
  const sub = document.getElementById('resSub');
  sub.textContent = (b.defeated?'Escudos esgotados!':(state.isReview?'Revisão concluída':'Missão concluída')) + ' · ' + t.name;
  sub.style.color = b.defeated ? '#fda4af' : 'var(--text-secondary)';
  document.getElementById('resScore').textContent = b.totalPoints;
  document.getElementById('mHits').textContent = b.hits+'/'+b.total;
  document.getElementById('mAcc').textContent = 'Acertos ('+acc+'%)';
  document.getElementById('mSpeed').textContent = '+'+b.speedBonus;
  document.getElementById('mStreak').textContent = b.bestStreak;
  document.getElementById('mStreakBonus').textContent = 'Melhor combo (+'+b.streakBonus+')';
  document.getElementById('mShields').textContent = b.shieldsLeft+'/'+START_SHIELDS;
  document.getElementById('resStatus').textContent = msg;
  const rb = document.getElementById('resReviewBtn');
  rb.classList.toggle('hidden', state.lastMissed.length === 0);
  rb.textContent = 'Revisar '+state.lastMissed.length+(state.lastMissed.length===1?' erro':' erros');
  document.getElementById('resList').innerHTML = state.answers.map((a,i) => {
    const q = Q_BY_ID[a.questionId]; if(!q) return '';
    return '<div class="list-row" style="align-items:flex-start;"><div style="flex:1;"><div style="color:'+(a.correct?'#6ee7b7':'#fda4af')+';font-weight:600;font-size:12px;">'+(a.correct?'ACERTO':'ERRO')+(a.timedOut?' · TEMPO ESGOTADO':'')+'</div><div style="margin-top:2px;">'+(i+1)+'. '+esc(q.prompt)+'</div>'+(!a.correct?'<div style="margin-top:3px;font-size:12px;color:var(--text-secondary);">Certa: <span style="color:#6ee7b7;">'+esc(q.options[0].text)+'</span></div>':'')+'</div><span class="mono" style="font-size:12px;color:var(--text-muted);">'+(a.correct?a.timeLeftSec.toFixed(1)+'s':esc(q.subtopic))+'</span></div>';
  }).join('');
}

function renderRank() {
  document.getElementById('rankTabs').innerHTML = ALL.map(id => '<button type="button" class="nav-btn '+(state.rankTheme===id?'active':'')+'" onclick="state.rankTheme=\''+id+'\';renderRank()">'+THEMES[id].short+'</button>').join('');
  const list = state.rankings[state.rankTheme] || [];
  document.getElementById('rankList').innerHTML = list.length === 0
    ? '<div style="padding:36px 20px;text-align:center;color:var(--text-secondary);">Ninguém pontuou em '+THEMES[state.rankTheme].name+' ainda.</div>'
    : list.map((it,i) => '<div class="list-row '+(state.user===it.u?'me':'')+'"><span><span class="mono" style="color:var(--text-secondary);margin-right:12px;">#'+(i+1)+'</span>'+esc(it.u)+(state.user===it.u?' <span style="color:#7dd3fc;font-size:12px;">(você)</span>':'')+'</span><span class="mono" style="font-weight:700;">'+it.s+' pts</span></div>').join('');
}

function renderHistory() {
  const seen = new Set(state.seenIds), pctAll = Math.round(seen.size / QUESTIONS.length * 100);
  document.getElementById('histSub').textContent = (state.user?'Comandante: '+state.user:'Progresso salvo neste navegador') + ' · ' + QUESTIONS.length + ' questões';
  document.getElementById('histTotal').textContent = seen.size+'/'+QUESTIONS.length+' ('+pctAll+'%)';
  document.getElementById('histBars').innerHTML = CORE.map(id => {
    const q = QUESTIONS.filter(x => x.theme===id), s = q.filter(x => seen.has(x.id)).length, p = q.length?Math.round(s/q.length*100):0;
    return '<div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px;"><span>'+THEMES[id].name+'</span><span class="mono" style="color:var(--text-secondary);">'+s+'/'+q.length+'</span></div><div class="bar-bg"><div class="bar-fill" style="width:'+Math.max(3,p)+'%;background:'+THEMES[id].accent+';opacity:'+(s?1:.25)+';"></div></div></div>';
  }).join('');
  document.getElementById('histList').innerHTML = state.history.length === 0
    ? '<div style="padding:32px 20px;text-align:center;color:var(--text-secondary);">Você ainda não concluiu nenhuma missão.</div>'
    : state.history.map(h => '<div class="list-row"><div><div style="font-weight:600;">'+esc((THEMES[h.theme]||{}).name||h.theme)+(h.isReview?' <span style="font-size:12px;color:var(--text-secondary);font-weight:400;">· Revisão</span>':'')+(h.defeated?' <span style="font-size:12px;color:#fda4af;font-weight:400;">· Escudos esgotados</span>':'')+'</div><div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">'+h.hits+'/'+h.total+' acertos · Melhor combo: '+h.bestStreak+'</div></div><span class="mono" style="font-weight:700;">'+h.score+' pts</span></div>').join('');
}

window.addEventListener('keydown', e => {
  if (state.view !== 'game') return;
  const tag = (e.target && e.target.tagName) || '';
  if (tag === 'INPUT' || tag === 'TEXTAREA') return;
  const entry = state.deck[state.idx]; if (!entry) return;
  const answered = state.answers.some(a => a.questionId === entry.item.id);
  if (!answered && state.shields > 0) {
    const k = e.key.toLowerCase();
    const idx = '1234'.indexOf(k) >= 0 ? '1234'.indexOf(k) : 'abcd'.indexOf(k);
    if (idx >= 0 && entry.shuffled[idx]) { e.preventDefault(); answerWave(entry.shuffled[idx].id, false); }
  } else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); nextWave(); }
});

(function initStars(){
  const cv = document.getElementById('starfield'), ctx = cv.getContext('2d');
  let W = window.innerWidth, H = window.innerHeight, mx = W/2, my = H/2;
  const stars = Array.from({length:90}, () => ({ x:Math.random(), y:Math.random(), r:0.6+Math.random()*1.6, a:0.25+Math.random()*0.65, d:0.2+Math.random()*0.8 }));
  function resize(){ W = cv.width = window.innerWidth; H = cv.height = window.innerHeight; }
  window.addEventListener('resize', resize); resize();
  window.addEventListener('pointermove', e => { mx = e.clientX; my = e.clientY; });
  function loop(t){
    ctx.clearRect(0,0,W,H);
    const ox = (mx/W-0.5)*28, oy = (my/H-0.5)*20;
    for(const s of stars){
      const px=(s.x*W-ox*s.d+W)%W, py=(s.y*H-oy*s.d+H)%H;
      ctx.globalAlpha=s.a*(0.75+0.25*Math.sin(t*0.002+s.x*20));
      ctx.fillStyle='#dcebff'; ctx.beginPath(); ctx.arc(px,py,s.r,0,Math.PI*2); ctx.fill();
    }
    ctx.globalAlpha=1; requestAnimationFrame(loop);
  }
  requestAnimationFrame(loop);
})();

(async function boot(){
  requestAnimationFrame(loopArena);
  const ok = await refreshState();
  if (ok) go('menu'); else { loadGuest(); go('auth'); }
})();
</script>
</body>
</html>
