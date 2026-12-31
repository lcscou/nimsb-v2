<?php

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Builds the Let's Talk About page pattern using Mesh Section (Light), nimsb/accordion-controls, and core/accordion.
 */
function nimsb_lets_talk_about_pattern_content(): string
{
	$topics = array(
		array(
			'title'      => 'Precision Medicine',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/1_PrecisionMedicine.jpg',
			'paragraphs' => array(
				'<strong>Precision Medicine</strong> is a modern approach to healthcare that customizes medical treatment based on individual characteristics. Traditional medicine, which often applies the same treatments to all patients with similar symptoms or conditions, follows a one-size-fits-all approach. This can lead to less effective treatments and more side effects.<br> Precision medicine, on the other hand, recognizes that each person is unique and may respond differently to the same treatment. Therefore, precision medicine, taking advantage of the most advanced molecular diagnostics, takes into account each person&#8217;s unique genetic makeup, their living environment and their lifestyle choices. By understanding these individual factors, doctors can tailor treatments that are more likely to be effective and cause fewer side effects.',
				'The greatest advantages of precision medicine include:',
				'At NOVA IMSB, we are committed to driving advancements in Precision Medicine through development and integration of state-of-the-art systems biology approaches to medical research and innovation. Our efforts contribute to early diagnostics and advanced therapeutic solutions, ultimately delivering real Precision Medicine to patients.',
			),
		),
		array(
			'title'      => 'Artificial Intelligence in Healthcare',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/2_ArtificialIntelligence.jpg',
			'paragraphs' => array(
				'Imagine a world where every medical treatment is precisely tailored to the individual. This scenario isn&#8217;t pulled from science fiction; it&#8217;s becoming a reality through the transformative power of <strong>Artificial Intelligence (AI)</strong> in healthcare. AI refers to advanced computer systems capable of performing tasks that typically require human intelligence, such as analyzing large datasets much faster and often more accurately than humans can.',
				'For decades, the medical field has employed a &#8220;one-size-fits-all&#8221; approach to treatment, which, while generally effective, isn&#8217;t optimized for individual patient needs. However, with the advent of AI, the practice of medicine is evolving towards what is known as Precision Medicine—treatments that are not only effective but also specifically tailored to individual characteristics.',
				'<strong>Early Diagnostics:</strong> One of the key advantages of AI in healthcare is its ability to enhance early diagnostics. AI technologies analyze patterns in extensive datasets, from genetic sequences to subtle variations in symptoms, allowing for the early detection of diseases. Identifying illnesses at their very onset enables medical professionals to administer treatments earlier, potentially improving patient outcomes significantly.',
				'<strong>Precise Therapy Creation:</strong> Beyond diagnostics, AI plays a crucial role in crafting personalized therapy plans. By interpreting a patient&#8217;s unique genetic makeup, AI algorithms can forecast how they might respond to various treatments. This predictive capability of AI allows healthcare providers to select therapies that are more likely to be effective and have fewer side effects, thus optimizing patient care.<br> The integration of AI into medical practice is transforming healthcare into a system that is more responsive, understanding, and adaptive to the needs of each patient. It&#8217;s not just about implementing new technologies; it&#8217;s about fundamentally enhancing the way healthcare is delivered.',
				'At NOVA IMSB, the integration of Artificial Intelligence into our systems biology frameworks is more than just an advancement in technology; it is a commitment to improving human health on a global scale. By harnessing AI, we are able to accelerate the pace of medical discoveries and the development of therapeutic solutions, thereby significantly reducing time from research to treatment. This use of AI not only boosts the efficiency of our research but also enhances the precision with which we can address complex medical challenges. As we continue to innovate, the application of AI in our processes promises to lower mortality rates, improve quality of life, and advance the frontiers of knowledge in the medical sciences. In this way, AI is essential in our mission to revolutionize healthcare and improve lives through science.',
			),
		),
		array(
			'title'      => 'Machine Learning in Healthcare',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/3_MachineLearning.jpg',
			'paragraphs' => array(
				'In recent years, <strong>Machine Learning</strong> has emerged as a powerful tool in the world of biomedical sciences, revolutionizing how we understand, diagnose, and treat various health conditions. By using advanced algorithms and computational models, machine learning helps us analyze complex biological data, leading to significant advancements in precision medicine and overall healthcare.',
				'<strong>What is Machine Learning?</strong>',
				'Machine learning is a branch of artificial intelligence (AI) that enables computers to learn from data and improve their performance without being explicitly programmed. By identifying patterns and making predictions, machine learning systems can process vast amounts of information quickly and accurately.',
				'<strong>Advancements in Biomedical Sciences</strong>',
				'Machine learning is driving progress in biomedical sciences by:<br> <strong>1. Analyzing Genetic Data:</strong> Machine learning algorithms can filter large-scale genomic data to identify genetic variants associated with diseases. This helps researchers uncover the genetic basis of complex conditions like cancer, diabetes, and neurological disorders.<br> <strong>2. Drug Discovery:</strong> By predicting how different molecules interact with biological targets, machine learning accelerates the discovery of new drugs. This not only reduces the time and cost of drug development but also improves the likelihood of finding effective treatments.<br> <strong>3. Understanding Diseases:</strong> Machine learning models can analyze medical images and clinical data to identify patterns that indicate the onset or progression of diseases. This leads to a better understanding of disease mechanisms and potential avenues for intervention.',
				'<strong>Precision Medicine:</strong> <strong>Tailored Treatments</strong>',
				'Precision medicine is an innovative approach that considers individual variability in genes, environment, and lifestyle when designing treatment plans. Machine learning plays a crucial role in this field by:<br> • <strong>Predicting Patient Outcomes:</strong> By analyzing patient data, machine learning models can predict how individuals will respond to specific treatments. This allows healthcare providers to tailor therapies to achieve the best possible outcomes.<br> • <strong>Identifying Biomarkers:</strong> Machine learning helps identify biomarkers—biological indicators that signal a disease state or response to treatment. These biomarkers guide personalized treatment plans, ensuring that patients receive the most effective therapies.<br> Machine learning is transforming biomedical sciences, precision medicine, and healthcare, offering unprecedented opportunities to enhance our understanding of diseases and improve patient outcomes. As we continue to harness the power of machine learning, we move closer to a future where healthcare is more personalized, efficient, and accessible for everyone.<br> Here, at NOVA IMSB by integrating machine learning into biomedical research and healthcare practices, we are paving the way for breakthroughs that will benefit society as a whole, ensuring better health and well-being for generations to come.',
			),
		),
		array(
			'title'      => 'Bioinformatics',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/4_Bioinformatics.jpg',
			'paragraphs' => array(
				'In today&#8217;s world, the vast amounts of data generated by scientific research offer incredible opportunities to transform healthcare.',
				'<strong>Bioinformatics</strong> is a field at the heart of this revolution. Bioinformatics involves using computers and software to analyze biological data, such as DNA sequences, protein structures, and gene expression patterns. By processing and interpreting this data, scientists can uncover insights into how diseases develop and progress, identify potential drug targets, and predict individual responses to treatments.',
				'One of the most exciting applications of bioinformatics is its role in early disease detection. By analyzing genetic information and other biomarkers, bioinformatics tools can help identify diseases at their earliest stages, often before symptoms appear. This early diagnosis can be crucial in managing conditions like cancer, where timely intervention can significantly improve outcomes.',
				'Bioinformatics also plays a key role in developing tailored treatments. By understanding the genetic makeup of an individual and the specific characteristics of their disease, scientists can design treatments that target the root cause more effectively. This personalized approach ensures that patients receive the right medication at the right dose, reducing side effects and improving the overall effectiveness of the treatment.',
				'Precision medicine is an innovative approach that considers individual variability in genes, environment, and lifestyle for each person. Bioinformatics enables precision medicine by providing the tools to analyze complex datasets and identify patterns that are not visible through traditional methods. This approach helps healthcare providers select the best therapies for individual patients, leading to better health outcomes and more efficient healthcare systems.',
				'By integrating bioinformatics into healthcare, we can improve the way diseases are diagnosed, treated, and prevented. This field offers the potential to transform our understanding of human health, leading to a future where medical care is more personalized, effective, and accessible to everyone.',
				'At NOVA IMSB using bioinformatics we combine biology, computer science, and information technology to make sense of complex biological data, paving the way for breakthroughs in early diagnostics, personalized treatments, and precision medicine.',
			),
		),
		array(
			'title'      => 'Omics: A Window into the Molecular World',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/5_Omics.jpg',
			'paragraphs' => array(
				'In the rapidly advancing field of biomedical science, the term &#8220;omics&#8221; has become a cornerstone in our understanding of life at the molecular level. But what does it actually mean?',
				'<strong>What is Omics?</strong>',
				'&#8220;Omics&#8221; refers to the collective technologies used to explore and analyze the various components of biological systems. Imagine trying to understand how a car works by studying not just the engine, but every single part and how it interacts with the others. Similarly, omics involves the study of a large set of molecules within a cell, tissue, or organism to gain a comprehensive view of how life operates at its most fundamental levels. By examining these elements in detail, scientists can piece together how biological systems function, how diseases develop, and potentially how they can be treated.',
				'<strong>Different Types of Omics</strong>',
				'Each &#8220;omics&#8221; field focuses on a specific category of molecules:',
				'<strong>Why Omics Matter</strong>',
				'The true power of omics lies in its ability to provide a holistic view of biological systems. Traditional biology often looked at one gene, one protein, or one metabolite at a time. Omics, on the other hand, allows researchers to look at thousands, even millions, of these molecules simultaneously. This big-picture approach enables a deeper understanding of the complexities of life and can lead to breakthroughs in medicine.',
				'For example, in precision medicine, omics technologies are used to tailor treatments to the individual. By understanding a patient&#8217;s unique genetic makeup (genomics), protein expression (proteomics), and metabolic profile (metabolomics), doctors can offer more personalized and effective treatments.',
				'<strong>The Future of Omics</strong>',
				'As omics technologies continue to evolve, they are set to revolutionize our approach to healthcare. The integration of different omics fields—known as multi-omics—is already helping scientists to uncover complex biological networks and identify new therapeutic targets.',
			),
		),
		array(
			'title'      => 'Transcriptomics and Its Role in Precision Medicine',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/6_Transcriptomics.jpg',
			'paragraphs' => array(
				'Transcriptomics is the study of RNA molecules within our cells. RNA acts as a messenger, carrying instructions from our DNA to produce proteins, which are essential for most functions in the body. By examining RNA, scientists can gain insight into the activity of genes and how cells function at a specific point in time.',
				'<strong>Why is This Important for Precision Medicine?</strong>',
				'Precision medicine aims to tailor medical treatment to the individual characteristics of each patient. Transcriptomics plays a crucial role in this process by allowing doctors and researchers to understand how a person’s genes are expressed in health and disease. This helps identify the underlying causes of an illness and allows for more targeted therapies that are customized to the patient&#8217;s unique genetic profile. In turn, this increases the likelihood of effective treatment with fewer side effects.',
				'<strong>Enhancing Early Diagnosis</strong>',
				'One of the key advantages of transcriptomics is its potential in early diagnosis. Changes in RNA can indicate the onset of diseases before symptoms are apparent. For example, in conditions such as cancer or cardiovascular diseases, RNA profiles can reveal early signs of abnormal activity, allowing doctors to diagnose and treat diseases at a much earlier stage when interventions are often more successful.',
				'<strong>Advancing Therapeutic Development</strong>',
				'Transcriptomics also contributes to the development of more effective treatments. By analyzing RNA in patients with a particular condition, researchers can identify patterns that indicate which treatments are likely to be most effective. This information is invaluable for discovering new drugs and improving existing therapies, ensuring treatments are more precise and better suited to individual patients.',
				'Therefore, transcriptomics provides a deeper understanding of how diseases develop and progress, helping to personalize medicine, improve early detection, and create more effective treatments for patients.',
			),
		),
		array(
			'title'      => 'Single-Cell Analysis and Its Role in Precision Medicine',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/7_SingleCell.jpg',
			'paragraphs' => array(
				'<strong>Single-cell analysis</strong> is a cutting-edge scientific technique that allows researchers to study individual cells in great detail. While traditional methods look at many cells together, single-cell analysis lets us zoom in and see the unique characteristics of each individual cell. This is important because, even within the same tissue or organ, cells can behave differently and have distinct functions. By analyzing these differences, scientists can uncover important insights about health and disease.',
				'<strong>How Does Single-Cell Analysis Work?</strong>',
				'In single-cell analysis, scientists use advanced tools to isolate individual cells from a sample, such as blood or tissue. Once isolated, these cells can be studied to understand their genetic makeup, behavior, and how they respond to various conditions. This level of detail was previously impossible to achieve, and now it helps researchers understand how different cells contribute to both normal body functions and the development of diseases.',
				'<strong>Single-Cell Analysis in Precision Medicine</strong>',
				'In <strong>Precision Medicine</strong>, the goal is to create personalized treatments based on a patient’s unique biology. Single-cell analysis plays a crucial role in achieving this by revealing how individual cells in a person’s body might react to treatment or develop disease. Here are some ways it helps:',
				'<strong>Why Is This Important?</strong>',
				'In the past, many treatments followed a &#8220;one-size-fits-all&#8221; approach, meaning that all patients with the same disease would receive the same treatment. However, we now know that everyone is different, and diseases can behave differently from person to person. Single-cell analysis helps uncover these differences at the most fundamental level, allowing doctors to provide truly personalized care.',
				'At NOVA IMSB, we are committed to advancing the use of single-cell analysis to better understand diseases and develop innovative treatments, bringing us closer to a future where medicine is truly personalized for every patient.',
			),
		),
		array(
			'title'      => 'Organ-on-a-Chip',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/8_OrganChip.jpg',
			'paragraphs' => array(
				'<strong>Organ-on-a-Chip: Revolutionizing Disease Diagnostics and Precision Medicine</strong>',
				'<strong>What is an Organ-on-a-Chip?</strong>',
				'An organ-on-a-chip is a cutting-edge technology that mimics the structure and function of human organs in a miniature, laboratory-friendly environment. These small devices contain living cells from human organs, such as the heart, lungs, liver, or kidneys, grown on a specially designed chip. By recreating the complex microarchitecture and physiological behaviors of real human organs, these chips allow scientists to study how tissues respond to various stimuli, like drugs, toxins, or diseases, in a highly controlled and scalable setting.',
				'<strong>A Powerful Tool for Early Disease Diagnostics</strong>',
				'Organ-on-a-chip technology is transforming how we approach early disease detection. By simulating organ responses to disease triggers, researchers can observe early-stage disease development in real time. This can help identify biomarkers—molecules that indicate the presence of a disease—much earlier than conventional methods. Early detection not only improves diagnosis but also enables timely intervention, increasing the chances of successful treatment.',
				'<strong>Accelerating the Discovery of New Therapies</strong>',
				'One of the biggest challenges in developing new drugs is ensuring they work effectively and safely in humans. Traditionally, animal models have been used for drug testing, but they often fail to predict how human bodies will react. Organ-on-a-chip provides a more accurate alternative by using human cells to replicate organ responses. This allows for high-throughput screening of potential new drugs, meaning researchers can test a wide variety of compounds quickly and efficiently. As a result, the discovery of new therapies is faster, safer, and more tailored to human biology, reducing the time and cost associated with bringing new treatments to market.',
				'<strong>Precision Medicine: Tailored Treatments for Every Individual</strong>',
				'Organ-on-a-chip also plays a vital role in the emerging field of precision medicine, where treatments are personalized based on an individual’s unique genetic makeup and lifestyle. By using a patient’s own cells to create a custom organ-on-a-chip, researchers can simulate how their body might respond to different drugs or treatment options. This personalized approach means that therapies can be tailored specifically to the individual, improving treatment outcomes and reducing side effects.',
				'For example, a cancer patient’s cells could be used to create a chip mimicking their own tumor. Scientists can then test various chemotherapy options on this personalized chip to determine which treatment is most effective for that patient, reducing the trial-and-error process of finding the right therapy.',
				'<strong>A Glimpse into the Future of Medicine</strong>',
				'The potential of organ-on-a-chip technology is vast. By improving early disease detection, accelerating drug discovery, and advancing precision medicine, it is paving the way for a future where healthcare is more personalized, efficient, and effective. This technology holds the key to unlocking faster, safer treatments for diseases that have challenged scientists for decades.',
				'Organ-on-a-chip is more than just a tool—it’s a game changer for medicine, enabling us to better understand diseases, develop new therapies, and create treatments that are uniquely suited to each patient',
			),
		),
		array(
			'title'      => 'Spatial multi-omics',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/9_SpatialMultiOmics.jpg',
			'paragraphs' => array(
				'<strong>Spatial multi-omics</strong> is a cutting-edge approach that allows scientists to study different layers of biological information (like genes, RNA, and proteins) within their natural environment in tissue samples. Unlike traditional methods that analyze these molecules separately or without considering their location, spatial multi-omics preserves the &#8220;where&#8221; aspect – showing exactly where in the tissue each molecule is found. This provides a much more complete picture of how cells function, interact, and organize within the body.',
				'In the context of Precision Medicine, spatial multi-omics has the potential to transform how we diagnose and treat diseases. By understanding the specific locations and interactions of molecules within tissues, researchers can detect disease-related changes earlier, leading to early diagnostics. For instance, identifying the exact areas in a tumor where specific genetic changes occur can help doctors predict how aggressive the cancer might be and choose the best treatment strategy.',
				'This approach also enables the development of more effective treatments by targeting disease at its origin, taking into account the complexity and unique makeup of a patient&#8217;s tissues. As it uncovers the spatial relationships between different cells and molecules, spatial multi-omics helps to pinpoint how these interactions drive health and disease, allowing for treatments that are highly personalized to each individual&#8217;s biology.',
				'So, spatial multi-omics provides a deeper understanding of how cells and their molecules behave in the context of their tissue environment, playing a vital role in advancing precision medicine by enabling earlier and more accurate diagnosis, as well as tailored treatments for better health outcomes.',
			),
		),
		array(
			'title'      => 'Quantitative Models for Biological Systems',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/10_QuantitativeModels.jpg',
			'paragraphs' => array(
				'Quantitative models for biological systems are mathematical tools used to better understand and predict how biological processes work. By using these models, scientists can represent the dynamics and interactions of cells, genes, proteins, and other biological components in a way that can be analyzed with numbers and equations. This helps to make sense of complex biological phenomena that would be difficult to study otherwise.',
				'In the field of Precision Medicine, these quantitative models play a key role. They allow researchers and doctors to simulate how diseases develop and progress in different individuals, which can lead to earlier diagnostics and more personalized treatment approaches. For example, these models can predict how a person’s body will respond to certain drugs, making it possible to choose the most effective treatment for that specific individual.',
				'By capturing the unique characteristics of each patient’s biological systems, quantitative models support precision medicine in tailoring healthcare based on a person’s specific genetic makeup, lifestyle, and environment. This not only improves the effectiveness of treatments but also helps in minimizing side effects, ultimately leading to better health outcomes.',
				'Therefore, quantitative models are powerful tools that help scientists and healthcare professionals understand the complexities of biology, enabling more accurate diagnostics and targeted treatments to improve individual and public health.',
			),
		),
		array(
			'title'      => 'What is Bioentrepreneurship?',
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2025/07/11_Bioenterpreneurship.jpg',
			'paragraphs' => array(
				'<strong>Bioentrepreneurship</strong> is the combination of biotechnology or life sciences with entrepreneurial principles to develop new and innovative solutions, products, or services. This approach focuses on addressing important challenges in healthcare, the environment, and agriculture by turning scientific discoveries into practical applications that improve our daily lives.',
				'Unlike traditional entrepreneurship, which can span a wide range of industries, bioentrepreneurship is specifically centered on using biological systems or organisms. This could include developing new medical treatments or diagnostics, creating sustainable agricultural practices, finding solutions for environmental protection, or advancing technologies for food production.',
				'Bioentrepreneurs often work to bridge the gap between research and market by taking scientific discoveries from the lab and transforming them into real-world products. This process involves not only a deep understanding of science but also skills in business development, marketing, regulatory affairs, and funding strategies.',
				'The field of bioentrepreneurship is essential for the growth of innovative solutions that enhance human health, contribute to sustainable development, and drive economic progress. It is a dynamic, multidisciplinary approach that brings science and business together to make a positive impact on society.',
			),
		),
	);

	$items_html = '';
	foreach ($topics as $topic) {
		$title = esc_html($topic['title']);
		$body_html = '';
		if ($topic['image'] !== '') {
			$img_url = esc_url($topic['image']);
			$body_html .= "<!-- wp:image {\"align\":\"center\",\"sizeSlug\":\"full\",\"linkDestination\":\"none\"} -->\n";
			$body_html .= "<figure class=\"wp-block-image aligncenter size-full\"><img src=\"{$img_url}\" alt=\"{$title}\"/></figure>\n";
			$body_html .= "<!-- /wp:image -->\n\n";
		}
		foreach ($topic['paragraphs'] as $p) {
			$body_html .= "<!-- wp:paragraph -->\n<p>{$p}</p>\n<!-- /wp:paragraph -->\n\n";
		}
		$body_html = trim($body_html);

		$items_html .= <<<HTML
<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{$title}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel">{$body_html}</div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"align":"full","className":"is-style-nimsb-mesh-section-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull is-style-nimsb-mesh-section-light" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0;margin-bottom:0">The New Era of Healthcare</h2>
<!-- /wp:heading -->

<!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion">{$items_html}</div>
<!-- /wp:accordion --></div>
<!-- /wp:group -->
HTML;
}
