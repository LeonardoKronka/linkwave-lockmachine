# Gerador do vídeo da mesa

Gera `../LockMachine-demonstracao.mp4` (72 s, 1920 × 1080, H.264) a partir do modelo 3D da prensa
(`firmware/caixa-3d/previa/modelo.json`), das fontes do site e de dois prints reais do app (dados fictícios).

1. Na raiz do projeto, rode o servidor do gerador:
   `php -d post_max_size=64M -S localhost:8092 docs/apresentacao/feira/gerador-video/roteador.php`
2. Abra http://localhost:8092 no Chrome. `?t=30` mostra o quadro de 30 s; "Tocar" mostra em tempo real.
3. Clique em "Gerar MP4": o navegador desenha os 2160 quadros, codifica (WebCodecs + mp4-muxer) e grava em
   `gerador-video/saida/`. Copie o arquivo para `docs/apresentacao/feira/`.

Os textos, os tempos e as falas ficam em `index.html` (`LEGENDAS`, `CONFERENCIAS`, `CHAVES`).
Se a prensa for impressa, dá para trocar a cena 3D por um vídeo filmado da peça real.
