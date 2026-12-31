<?php

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Builds the Let's Play and Learn Together page pattern using nimsb/accordion-controls and core/accordion.
 */
function nimsb_lets_play_and_learn_together_pattern_content(): string
{
	$sections = array(
		array(
			'heading' => '1. MEDICINA DE PRECISÃO / PRECISION MEDICINE',
			'items'   => array(
				array(
					'title'  => 'Já ouviste falar da Medicina de Precisão?',
					'image'  => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/mp.png',
					'blocks' => array(
						array('type' => 'p', 'html' => '<strong>Vamos Explorar a Medicina de Precisão!</strong>'),
						array('type' => 'p', 'html' => 'Olá! Já reparaste como cada pessoa é um pouco diferente? Algumas gostam de pizza, outras preferem hambúrgueres. Há quem adore nadar e quem prefira jogar videojogos. Sabes que mais? O mesmo acontece com a nossa saúde! Nem todos os corpos funcionam da mesma maneira, e é aí que <strong>a Medicina de Precisão </strong>entra – como um super-herói para os cuidados de saúde!'),
						array('type' => 'p', 'html' => '<strong>O Problema do Tamanho Úni</strong><strong>co </strong>'),
						array('type' => 'p', 'html' => 'Imagina se todos na tua turma tivessem de usar o mesmo tamanho de sapatos. Alguns iam sentir-se super desconfortáveis, certo? É mais ou menos assim que a medicina tradicional funciona – dá o mesmo tratamento a toda a gente, mesmo que não seja perfeito para todos.'),
						array('type' => 'p', 'html' => '<strong>E a Medicina de Precisão? </strong>'),
						array('type' => 'p', 'html' => 'A Medicina de Precisão é como ter um par de sapatos feito só para ti! Ela olha para o que te torna especial – os teus genes (o plano do teu corpo), o lugar onde vives e o teu estilo de vida (o que comes, quanto brincas ao ar livre, etc.). Os médicos usam estas informações para escolher o tratamento perfeito que funciona melhor para ti!'),
						array('type' => 'p', 'html' => '<strong>Porque é Tão Incrível? </strong>'),
						array('type' => 'p', 'html' => 'Aqui estão as razões que tornam a Medicina de Precisão tão incrível:'),
						array('type' => 'ul', 'items' => array(
							'<strong>Funciona melhor! </strong>Recebes tratamentos feitos à tua medida, como uma receita personalizada!',
							'<strong>Menos efeitos secundários! </strong>É como usar sapatos que te servem – sem mais bolhas!',
							'<strong>Prevenção antecipada! </strong>Os médicos podem descobrir o que te pode deixar doente e parar o problema antes que aconteça.',
							'<strong>Totalmente personalizada! </strong>Recebes cuidados de saúde tão únicos como os teus passatempos favoritos!',
						)),
						array('type' => 'p', 'html' => '<strong>O Superpoder do NOVA IMSB</strong>'),
						array('type' => 'p', 'html' => 'Na NOVA IMSB, os cientistas estão numa missão para garantir que todos recebem os cuidados perfeitos de que precisam! Usamos ferramentas especiais para entender melhor o teu corpo e criar novas formas de ajudar os médicos a cuidar de pessoas como tu, da melhor maneira possível.'),
						array('type' => 'p', 'html' => 'Então, da próxima vez que ouvires falar de médicos e cientistas, lembra-te: eles estão a trabalhar para garantir que os cuidados de saúde te servem como os teus ténis favoritos! Não é incrível? 🙂'),
					),
				),
				array(
					'title'  => 'Have you ever heard about the Precision Medicine? (EN)',
					'image'  => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/mp.png',
					'blocks' => array(
						array('type' => 'p', 'html' => '<strong>Let’s Explore Precision Medicine!</strong>'),
						array('type' => 'p', 'html' => 'Hey there! Have you ever noticed how everyone is a little different? Some people like pizza, others prefer burgers. Some people love swimming, while others enjoy playing video games. Well, guess what? The same thing happens with our health! Not everyone’s body works the same way, and that’s where <strong>Precision Medicine</strong> comes in—like a superhero for healthcare!'),
						array('type' => 'p', 'html' => '<strong>The One-Size-Fits-All Problem</strong>'),
						array('type' => 'p', 'html' => 'Imagine if everyone in your class had to wear the same size of shoes. Some kids would be super uncomfortable, right? That’s kind of how <strong>traditional medicine</strong> works—it gives the same treatment to everyone, even if it doesn&#8217;t fit perfectly.'),
						array('type' => 'p', 'html' => '<strong>And what about Precision Medicine? </strong>'),
						array('type' => 'p', 'html' => 'Precision Medicine is like getting a pair of shoes made just for you! It looks at what makes <strong><em>you</em></strong> special—your <strong>genes</strong> (your body’s blueprint), where you live, and how you live (like what you eat and how much you play outside). Doctors use this information to pick the perfect treatment that works best for you!'),
						array('type' => 'p', 'html' => '<strong>Why Is It So Cool?</strong>'),
						array('type' => 'p', 'html' => 'Here’s why Precision Medicine is awesome:'),
						array('type' => 'ol', 'items' => array(
							'<strong> It works better!</strong> You get treatments made just for you, like a custom recipe!',
							'<strong> Fewer side effects!</strong> It’s like getting shoes that fit—no more blisters!',
							'<strong> Early problem-solving!</strong> Doctors can find out what might make you sick and stop it before it even happens.',
							'<strong> Totally personalized!</strong> You get healthcare that’s as unique as your favorite hobbies!',
						)),
						array('type' => 'p', 'html' => '<strong>NOVA IMSB Superpower</strong>'),
						array('type' => 'p', 'html' => 'At NOVA IMSB, scientists are on a mission to ensure everyone gets the perfect care! We use special tools to better understand your body and create new ways to help doctors take care of people like you in the best way possible.'),
						array('type' => 'p', 'html' => 'So next time you hear about doctors and scientists, remember: they’re working to ensure healthcare fits you like your favorite sneakers! How cool is that? 🙂'),
					),
				),
			),
		),
		array(
			'heading' => '2. INTELIGÊNCIA ARTIFICIAL / ARTIFICIAL INTELLIGENCE',
			'items'   => array(
				array(
					'title'  => 'O Ajudante Mágico: Como a Inteligência Artificial Está a Transformar a Saúde',
					'image'  => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/ai.png',
					'blocks' => array(
						array('type' => 'p', 'html' => 'Imagina que és um detetive a resolver um mistério. Mas, em vez de encontrares pistas num local de crime, estás a procurar pistas dentro do corpo humano para ajudar as pessoas a sentirem-se melhor. É divertido, não achas? É isso que os médicos e cientistas fazem todos os dias. Agora, imagina que eles têm um super-robô muito inteligente que consegue pensar rapidamente, encontrar padrões que os humanos podem não perceber e dar respostas em tempo recorde. Isso é o que a Inteligência Artificial, ou IA, está a fazer na área da saúde—é como um ajudante genial para os médicos!'),
						array('type' => 'p', 'html' => '<strong>Como Funciona a IA na Saúde?</strong>'),
						array('type' => 'p', 'html' => 'A IA é um tipo de tecnologia de computador que consegue aprender, pensar e resolver problemas. Não usa bata branca nem estetoscópio, mas ajuda médicos e cientistas de formas incríveis. Por exemplo:'),
						array('type' => 'ol', 'items' => array(
							'<strong>Encontrar Pistas Cedo:</strong><br> A IA é como um super-herói com visão de raio-x! Consegue identificar pequenas mudanças na saúde de uma pessoa antes mesmo de ela sentir que está doente. Por exemplo, pode analisar milhões de relatórios médicos e perceber padrões que indicam que alguém pode desenvolver uma doença. Encontrar estas pistas cedo ajuda os médicos a começar os tratamentos mais rapidamente, dando às pessoas uma melhor hipótese de ficarem saudáveis.',
							'<strong>Criar Tratamentos Personalizados:</strong><br> Imagina que toda as pessoas recebem o mesmo sabor de gelado, mesmo que o sabor favorito de cada uma seja diferente. É desta forma que os tratamentos funcionavam antigamente—iguais para todos. Mas a IA está a mudar isso! Ajuda os médicos a descobrir exatamente o que cada paciente precisa. A IA analisa diferentes factos, como por exemplo o ADN de uma pessoa (o código especial que faz de ti quem TU és!) e decide qual o melhor tratamento para essa pessoa. É como teres o teu próprio sabor de gelado feito à medida—perfeito só para ti!',
						)),
						array('type' => 'p', 'html' => '<strong>Porque é que a IA é tão Importante?</strong>'),
						array('type' => 'p', 'html' => 'A IA está a ajudar médicos e cientistas a salvar vidas, mais rápido e melhor do que nunca. Eis como:'),
						array('type' => 'ul', 'items' => array(
							'<strong>Descobertas Mais Rápidas:</strong> A IA consegue analisar montanhas de informações muito depressa. Isto significa que os cientistas podem encontrar curas e tratamentos mais rapidamente.',
							'<strong>Medicina Mais Segura:</strong> Ao compreender como diferentes corpos reagem aos medicamentos, a IA ajuda os médicos a identificar tratamentos com menos efeitos secundários.',
							'<strong>Decisões Mais Inteligentes:</strong> A IA dá aos médicos informações extra, ajudando-os a tomar as melhores decisões para os pacientes.',
						)),
						array('type' => 'p', 'html' => '<strong>Um Mundo Cheio de Possibilidades</strong>'),
						array('type' => 'p', 'html' => 'Com a IA, a saúde está a tornar-se mais inteligente todos os dias. Doenças que antes eram muito difíceis de tratar podem em breve ter melhores soluções. E os médicos podem passar mais tempo a cuidar das pessoas em vez de perderem horas a procurar informações nos ficheiros ou dados.'),
						array('type' => 'p', 'html' => 'Na NOVA IMSB, usamos a IA para ajudar médicos e cientistas a fazerem melhor o seu trabalho. Juntos, estamos a trabalhar para tornar o mundo num lugar mais saudável e feliz—uma descoberta de cada vez. Por isso, da próxima vez que ouvires falar de IA, lembra-te: não se trata apenas de robôs ou computadores—é sobre usar estas ferramentas incríveis para melhorar as vidas de todas as pessoas, incluindo a tua!'),
					),
				),
				array(
					'title'  => 'The Magic Helper: How Artificial Intelligence is Changing Healthcare (EN)',
					'image'  => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/ai.png',
					'blocks' => array(
						array('type' => 'p', 'html' => 'Imagine you’re a detective, trying to solve a mystery. But instead of finding clues in a crime scene, you’re searching for clues inside the human body to make people feel better. Pretty cool, right? That’s what doctors and scientists do every day. Now, imagine if they had a super-smart robot helper that could think really fast, find patterns that humans might miss, and give answers quicker than ever. That’s what Artificial Intelligence, or AI, is doing in healthcare—it’s like a genius sidekick for doctors!'),
						array('type' => 'p', 'html' => '<strong>How Does AI Work in Healthcare?</strong>'),
						array('type' => 'p', 'html' => 'AI is a kind of computer technology that can learn, think, and solve problems. It doesn’t wear a lab coat or use a stethoscope, but it helps doctors and scientists in amazing ways. For example:'),
						array('type' => 'ol', 'items' => array(
							'<strong>Finding Clues Early:</strong><br> AI is like a superhero with x-ray vision! It can spot tiny changes in a person’s health before they even feel sick. For instance, it can study millions of medical reports and notice patterns that might mean someone could develop a disease. Catching these clues early can help doctors start treatments sooner, giving people a better chance of staying healthy.',
							'<strong>Building Special Treatments:</strong><br> Imagine everyone gets the same kind of ice cream, no matter what their favorite flavor is. That’s how treatments used to be—one size fits all. But AI is changing that! It helps doctors figure out exactly what each patient needs. AI looks at things like a person’s DNA (the special code that makes you YOU!) and decides which treatment will work best for them. It’s like getting your very own custom-made ice cream flavor—perfect just for you!',
						)),
						array('type' => 'p', 'html' => '<strong>Why is AI So Important?</strong>'),
						array('type' => 'p', 'html' => 'AI is helping doctors and scientists save lives, faster and better than ever before. Here’s how:'),
						array('type' => 'ul', 'items' => array(
							'<strong>Faster Discoveries:</strong> AI can sort through mountains of information super quickly. This means scientists can find cures and treatments faster.',
							'<strong>Safer Medicine:</strong> By understanding how different bodies react to medicines, AI helps doctors choose treatments with fewer side effects.',
							'<strong>Smarter Decisions:</strong> AI gives doctors extra knowledge, helping them make the best choices for their patients.',
						)),
						array('type' => 'p', 'html' => '<strong>A World Full of Possibilities</strong>'),
						array('type' => 'p', 'html' => 'With AI, healthcare is becoming smarter every day. Diseases that were once very hard to treat might soon have better solutions. Doctors can spend more time caring for people instead of searching through endless files or data.'),
						array('type' => 'p', 'html' => 'At NOVA IMSB, we’re using AI to help doctors and scientists do their best work. Together, we’re working to make the world a healthier and happier place—one discovery at a time. So, next time you hear about AI, remember: it’s not just about robots or computers—it’s about using these amazing tools to make lives better for everyone, including you.'),
					),
				),
			),
		),
		array(
			'heading' => '3. MACHINE LEARNING',
			'items'   => array(
				array(
					'title'  => 'O Aprendiz Inteligente: Como o Machine Learning está a Ajudar os Médicos a Salvar Vidas',
					'image'  => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/machine.png',
					'blocks' => array(
						array('type' => 'p', 'html' => 'Imagina que estás numa aula com um professor que é excelente a aprender coisas novas. Cada vez que o professor encontra um problema, torna-se mais rápido e melhor a resolvê-lo. Agora, imagina que tínhamos computadores capazes de fazer o mesmo para ajudar médicos e cientistas a entender doenças, a encontrar tratamentos e a cuidar melhor das pessoas. É disso que trata o <strong>Machine Learning (ML)</strong>!'),
						array('type' => 'p', 'html' => '<strong>O Que é o Machine Learning?</strong>'),
						array('type' => 'p', 'html' => 'O Machine Learning (ML) é como dar um superpoder aos computadores: a capacidade de aprender com dados, reconhecer padrões e fazer previsões inteligentes—tudo sem precisar de alguém a dar-lhes instruções detalhadas. É como ensinar um robô a andar de bicicleta, apenas ao observar pessoas a pedalar, sem explicar cada passo.'),
						array('type' => 'p', 'html' => 'Mas em vez de bicicletas, o Machine Learning trabalha com informações de saúde, como dados genéticos, imagens médicas e registos de pacientes, para ajudar os médicos a resolver mistérios sobre doenças.'),
						array('type' => 'p', 'html' => '<strong>Como é que o ML Ajuda na Área da Saúde?</strong>'),
						array('type' => 'ol', 'items' => array(
							'<strong>Encontrar Pistas no ADN:</strong><br> O Machine Learning é como um caçador de tesouros para o ADN! Analisa enormes montanhas de dados genéticos para encontrar pequenas alterações nos nossos genes que possam explicar porque é que algumas pessoas ficam doentes. Isto ajuda os cientistas a compreender doenças como o cancro ou a diabetes e a procurar formas de as prevenir.',
							'<strong>Acelerar a Descoberta de Medicamentos:</strong><br> Sabias que podem ser necessários anos para descobrir novos medicamentos? O ML atua como um assistente super-rápido. Ao prever como diferentes moléculas funcionam, ajuda os cientistas a descobrir quais os medicamentos que poderão ser mais eficazes, tornando o processo mais rápido e menos caro.',
							'<strong>Compreender Doenças:</strong><br> Imagina uma lupa superinteligente que pode olhar para imagens médicas, como raios-X ou ressonâncias magnéticas, e encontrar pistas sobre como uma doença está a evoluir. O ML faz exatamente isso! Encontra padrões em imagens e dados que os humanos podem não perceber, ajudando os médicos e os cientistas a entender melhor as doenças.',
						)),
					),
				),
				array(
					'title'  => 'The Smart Learner: How Machine Learning is Helping Doctors Save Lives (EN)',
					'image'  => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/machine.png',
					'blocks' => array(
						array('type' => 'p', 'html' => 'Imagine you’re in a class where the teacher is really good at learning new things. Every time the teacher sees a new problem, they get faster and better at solving it. Now, imagine if we had computers that could do the same thing to help doctors and scientists understand diseases, find treatments, and take better care of people. That’s what <strong>Machine Learning</strong> is all about!'),
						array('type' => 'p', 'html' => '<strong>What is Machine Learning?</strong>'),
						array('type' => 'p', 'html' => 'Machine Learning (ML) is like giving computers a superpower: the ability to learn from data, recognize patterns, and make smart predictions—all without needing someone to tell them exactly what to do. It’s like teaching a robot to ride a bike by letting it watch people cycle instead of giving step-by-step instructions.'),
						array('type' => 'p', 'html' => 'But instead of bikes, Machine Learning works with health information like genetic data, medical images, and patient records to help doctors solve mysteries about diseases.'),
						array('type' => 'p', 'html' => '<strong>How Does ML Help in Healthcare?</strong>'),
						array('type' => 'ol', 'items' => array(
							'<strong>Finding Genetic Clues:</strong><br> Machine Learning is like a treasure hunter for DNA! It looks through mountains of genetic data to find tiny changes in our genes that might explain why someone gets sick. This helps scientists understand diseases like cancer or diabetes and search for ways to stop them.',
							'<strong>Speeding Up Medicine Discovery:</strong><br> Did you know it can take years to discover new medicines? ML acts like a super-speedy assistant. By predicting how different molecules work, it helps scientists figure out which medicines might work best, making the process faster and less expensive.',
							'<strong>Understanding Diseases:</strong><br> Imagine a super-smart magnifying glass that can look at medical pictures, like X-rays or MRIs, and find clues about how a disease is progressing. ML does just that! It spots patterns in images and data that humans might miss, helping doctors understand illnesses better.',
						)),
					),
				),
			),
		),
	);

	$sections_html = '';
	foreach ($sections as $section) {
		$section_heading = esc_html($section['heading']);
		$items_html      = '';

		foreach ($section['items'] as $item) {
			$title     = esc_html($item['title']);
			$text_html = '';

			foreach ($item['blocks'] as $block) {
				if ($block['type'] === 'p') {
					$text_html .= "<!-- wp:paragraph -->\n<p>{$block['html']}</p>\n<!-- /wp:paragraph -->\n\n";
				} else {
					$ordered   = $block['type'] === 'ol';
					$list_tag  = $ordered ? 'ol' : 'ul';
					$list_attr = $ordered ? ' {"ordered":true}' : '';
					$li_html   = '';
					foreach ($block['items'] as $li) {
						$li_html .= "<!-- wp:list-item -->\n<li>{$li}</li>\n<!-- /wp:list-item -->\n\n";
					}
					$li_html    = trim($li_html);
					$text_html .= "<!-- wp:list{$list_attr} -->\n<{$list_tag} class=\"wp-block-list\">{$li_html}</{$list_tag}>\n<!-- /wp:list -->\n\n";
				}
			}
			$text_html = trim($text_html);

			if ($item['image'] !== '') {
				$img_url = esc_url($item['image']);
				$panel_body = <<<HTML
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"68%"} -->
<div class="wp-block-column" style="flex-basis:68%">{$text_html}</div>
<!-- /wp:column -->

<!-- wp:column {"width":"32%"} -->
<div class="wp-block-column" style="flex-basis:32%"><!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="{$img_url}" alt="{$title}"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
HTML;
			} else {
				$panel_body = $text_html;
			}

			$items_html .= <<<HTML
<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{$title}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel">{$panel_body}</div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->
HTML;
		}

		$sections_html .= <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">{$section_heading}</h3>
<!-- /wp:heading -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion">{$items_html}</div>
<!-- /wp:accordion --></div>
<!-- /wp:group -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0;margin-bottom:0">Let’s discover the wonders of science</h2>
<!-- /wp:heading -->

<!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group -->

{$sections_html}</div>
<!-- /wp:group -->
HTML;
}
