<?php

namespace App\Services;

class DeltionXerteKnowledgeBase
{
    public const SOURCE_URL = 'https://xerte.deltion.nl/play.php?template_id=11228#page2section4';

    /**
     * Curated text from the Deltion Xerte module. Keep this data limited to
     * statements and criteria present in that module; it is the chat's only
     * source for portfolio rules and assessment criteria.
     */
    private const PROCESSES = [
        'B1K1W1' => [
            'source_section' => 'page5section4',
            'title' => 'Stemt opdracht af, plant werkzaamheden en bewaakt de voortgang',
            'task' => 'Overlegt met de opdrachtgever wat ontwikkeld moet worden en wanneer het klaar moet zijn. Schat de hoeveelheid werk in en maakt een planning. Houdt bij wat gedaan is en welke taken nog moeten worden uitgevoerd. Bespreekt een dreigende planningsoverschrijding met de opdrachtgever en zoekt samen een oplossing.',
            'competencies' => ['Samenwerken', 'Overleggen', 'Analyseren', 'Plannen', 'Organiseren', 'Onderzoeken'],
            'criteria_25604' => [
                'Eisen / wensen (cruciaal): De uitgangspunten, technische en functionele eisen en wensen zijn bepaald en gedocumenteerd.',
                'Planning: Op basis van de functionaliteit is een complete en realistische planning gemaakt.',
                'Bewaken voortgang: De gestelde doelen en planning zijn bewaakt.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Afstemmen opdracht (cruciaal): De opdracht, doelen en planning zijn afgestemd.',
                'Bewaken voortgang: De kandidaat houdt bij welke werkzaamheden zijn uitgevoerd, welke nog uitgevoerd moeten worden en gaat na of de planning in gevaar komt.',
                'Reageert op afwijkingen: Signaleert afwijkingen in doelen en planning, meldt dit en zoekt in overleg een (tussen)oplossing.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Agenda’s van bijeenkomsten', 'Correspondentie met teamleden', 'Correspondentie met opdrachtgever', 'Git history', 'Kanbanborden', 'Notulen', 'Product backlog', 'Projectkaarten', 'Retrospectiveformulieren', 'Sprint backlog en taken', 'Vergaderverzoeken', 'Voortgangskaarten'],
        ],
        'B1K1W2' => [
            'source_section' => 'page6section4',
            'title' => 'Maakt een technisch ontwerp voor software',
            'task' => 'Maakt op basis van wensen en eisen meerdere softwareontwerpen en werkt het meest kansrijke alternatief uit. Houdt rekening met ontwikkelomgeving, programmeertaal, techniek, privacy, veiligheid en wetgeving.',
            'competencies' => ['Vakdeskundigheid toepassen', 'Instructies opvolgen', 'Procedures volgen', 'Behoeften van klant centraal stellen', 'Verwachtingen van klant centraal stellen'],
            'criteria_25604' => [
                'Ontwerp (cruciaal): De eisen en wensen zijn vertaald naar een passend, eenduidig en volledig ontwerp.',
                'Schematechnieken: Relevante of toepasselijke schematechnieken zijn gebruikt, bijvoorbeeld activiteitendiagram, klassendiagram, ERD of use-case diagram.',
                'Onderbouwing (cruciaal): Ontwerpkeuzes zijn onderbouwd met steekhoudende argumenten; haalbaarheid, privacy en security zijn meegewogen.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Ontwerp (cruciaal): Eisen, wensen en technische randvoorwaarden zijn vertaald naar een passend, eenduidig en volledig (deel)ontwerp.',
                'Schematechnieken: Relevante of toepasselijke schematechnieken zijn gebruikt, bijvoorbeeld activiteitendiagram, klassendiagram, ERD of use-case diagram.',
                'Onderbouwing (cruciaal): Ontwerpkeuzes zijn onderbouwd met steekhoudende argumenten die passen bij de praktijkrichting.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Code comments', 'E-mails', 'Notulen van vergaderingen', 'Projectkaarten', 'Retrospectiveformulieren', 'Schema’s zoals wireframes, mockups, stroomschema’s, ERD’s, UML- en sequence-diagrammen', 'Verantwoordingsdocumenten', 'Voortgangskaarten'],
        ],
        'B1K1W3' => [
            'source_section' => 'page7section4',
            'title' => 'Realiseert (onderdelen van) software',
            'task' => 'Programmeert software volgens planning en wensen en eisen van de opdrachtgever. Volgt codeconventies en gebruikt functies, objecten en klassen voor overzichtelijke code. Kan uitleggen hoe externe libraries en code van anderen gebruikt zijn en hoe die werken. Houdt rekening met privacy, veiligheid en wetgeving.',
            'competencies' => ['Samenwerken', 'Overleggen', 'Vakdeskundigheid toepassen', 'Kwaliteit leveren', 'Instructies opvolgen', 'Procedures volgen', 'Met druk omgaan', 'Met tegenslag omgaan'],
            'criteria_25604' => [
                'Gerealiseerde functionaliteit (cruciaal): Voldoende inhoud van de functionaliteit is binnen de gestelde of geplande tijd gerealiseerd.',
                'Kwaliteit opgeleverde functionaliteit: Opgeleverde functionaliteiten voldoen aan eisen en wensen.',
                'Kwaliteit code (cruciaal): De kwaliteit van de code is goed.',
                'Versiebeheer (cruciaal): Versiebeheer is effectief toegepast.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Gerealiseerde functionaliteit (cruciaal): Voldoende inhoud van de functionaliteit is binnen de gestelde of geplande tijd gerealiseerd.',
                'Kwaliteit opgeleverde functionaliteit: Opgeleverde functionaliteiten voldoen aan eisen en wensen.',
                'Kwaliteit code (cruciaal): De kwaliteit van de code is goed.',
                'Versiebeheer (cruciaal): Versiebeheer is effectief toegepast.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Code(blokken), eventueel delen van het programma', 'Git history', 'Kanbanbord', 'Projectkaarten', 'Retrospectiveformulieren', 'Voortgangskaarten'],
        ],
        'B1K1W4' => [
            'source_section' => 'page8section4',
            'title' => 'Test software',
            'task' => 'Test geprogrammeerde software met een passende testvorm, bijvoorbeeld unit-, integratie- of acceptatietest. Bepaalt wat nodig is, zoals testomgeving of testdata, voert testen uit en trekt conclusies uit testresultaten.',
            'competencies' => ['Formuleren', 'Rapporteren', 'Vakdeskundigheid toepassen', 'Analyseren', 'Conclusies trekken', 'Instructies opvolgen', 'Procedures volgen'],
            'criteria_25604' => [
                'Testplan (cruciaal): Testcases sluiten aan op de functionaliteit en bevatten alle scenario’s.',
                'Testscenario (cruciaal): Voor alle toegewezen of geplande functionaliteit zijn testscenario’s of testcases gemaakt.',
                'Testen: Testactiviteiten zijn correct en volgens het testplan uitgevoerd.',
                'Testrapport: Bevat testresultaten van alle functionaliteiten en bij alle resultaten de juiste conclusies.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Aanpak (cruciaal): Passende testvormen en testmethodieken zijn gekozen.',
                'Testscenario (cruciaal): Voor alle toegewezen of geplande functionaliteit zijn testscenario’s of testcases gemaakt.',
                'Testen: Testactiviteiten zijn snel, correct en adequaat uitgevoerd.',
                'Testrapport: Bevat testresultaten van alle functionaliteiten en bij alle resultaten de juiste conclusies.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Git history', 'Projectkaarten', 'Retrospectiveformulieren', 'Testplannen', 'Testverslagen', 'Verbetervoorstellen voor software', 'Voortgangskaarten'],
        ],
        'B1K1W5' => [
            'source_section' => 'page9section4',
            'title' => 'Doet verbetervoorstellen voor de software',
            'task' => 'Doet op basis van testresultaten, overleg met klant of leidinggevende of eigen inzicht verbetervoorstellen. Benoemt de werkzaamheden en termijn. Verwerkt voorstellen na overleg en akkoord in de planning.',
            'competencies' => ['Samenwerken', 'Overleggen', 'Analyseren', 'Plannen', 'Organiseren', 'Vakdeskundigheid toepassen'],
            'criteria_25604' => [
                'Analyseren: Analyseert systematisch alle beschikbare informatiebronnen voor mogelijke softwareaanpassingen.',
                'Verbeter-voorstellen (cruciaal): Interpreteert en vertaalt wensen, reacties, testresultaten en/of meldingen naar realiseerbare verbetervoorstellen.',
                'Planning: Stelt benodigde werkzaamheden en een haalbare planning vast.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Analyseren: De kandidaat analyseert systematisch alle beschikbare informatiebronnen voor mogelijke softwareaanpassingen.',
                'Verbeter-voorstellen (cruciaal): De kandidaat interpreteert en vertaalt wensen, reacties, testresultaten en/of meldingen naar realiseerbare verbetervoorstellen.',
                'Planning: De kandidaat stelt benodigde werkzaamheden en een haalbare planning vast.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Code(blokken), eventueel delen van het programma', 'Git history', 'Testverslagen', 'Userstories', 'Projectkaarten', 'Retrospectiveformulieren', 'Verbeterdocumentatie', 'Voortgangskaarten'],
        ],
        'B1K2W1' => [
            'source_section' => 'page11section4',
            'title' => 'Werkt samen in een projectteam',
            'task' => 'Overlegt regelmatig met projectteam en leidinggevende over eigen werkzaamheden, resultaten, ideeën, oplossingen, mening, uitdagingen en moeilijkheden. Maakt na overleg vervolgafspraken en legt die vast.',
            'competencies' => ['Samenwerken', 'Overleggen', 'Formuleren', 'Rapporteren', 'Instructies opvolgen', 'Procedures volgen', 'Leren'],
            'criteria_25604' => [
                'Actieve deelname: Neemt actief deel aan overleg, brengt relevante onderwerpen in en stelt de juiste vragen.',
                'Afstemmen: Stemt regelmatig en tijdig met projectteamleden en opdrachtgever af over voortgang en knelpunten.',
                'Afspraken vastleggen: Gemaakte afspraken zijn eenduidig vastgelegd.',
                'Afspraken nakomen: De kandidaat houdt zich aan gemaakte afspraken.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Projectmethodiek: De kandidaat werkt volgens een projectmethodiek.',
                'Informeren: Informeert over eigen werkzaamheden en resultaten en informeert naar het handelen van anderen.',
                'Oplossingen: Draagt ideeën en/of oplossingen aan en neemt deze in ontvangst.',
                'Afspraken maken en nakomen: Werkafspraken met leidinggevende, collega’s en/of projectteam zijn gemaakt en nagekomen.',
                'Geven van feedback: Geeft constructieve feedback over het werk en/of de inbreng van anderen.',
                'Ontvangen van feedback: Stelt zich open voor feedback en vraagt expliciet naar de mening en ideeën van anderen.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Agenda’s', 'Git history', 'Kanbanborden', 'Notulen', 'Projectkaarten', 'Retrospectiveformulieren', 'Verslagen', 'Voortgangskaarten'],
        ],
        'B1K2W2' => [
            'source_section' => 'page12section4',
            'title' => 'Presenteert het opgeleverde werk',
            'task' => 'Presenteert gemaakt werk aan opdrachtgever, leidinggevende of teamgenoten. Toont functionaliteiten, vertelt over bedachte oplossingen, beantwoordt vragen en motiveert gemaakte keuzes.',
            'competencies' => ['Presenteren', 'Vakdeskundigheid toepassen'],
            'criteria_25604' => [
                'Presentatie inhoud: Legt functionaliteiten uit met een goed opgebouwd en met argumenten onderbouwd verhaal.',
                'Presentatie-technieken: Stemt communicatiestijl en presentatiemiddelen af op toehoorders.',
                'Beantwoording vragen: Beantwoordt vragen met steekhoudende argumenten.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Presentatie inhoud: Legt functionaliteiten uit met een goed opgebouwd en met argumenten onderbouwd verhaal.',
                'Afstemmen doelgroep: Stemt communicatiestijl en presentatiemiddelen af op toehoorders.',
                'Beantwoorden vragen: Beantwoordt vragen met steekhoudende argumenten.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Agendapunt', 'Presentatie, bijvoorbeeld filmpje van (deel van) presentatie, verslag van toeschouwer of beoordeling van klant/opdrachtgever', 'Projectkaarten', 'Retrospectiveformulieren', 'Voortgangskaarten'],
        ],
        'B1K2W3' => [
            'source_section' => 'page13section4',
            'title' => 'Evalueert de samenwerking',
            'task' => 'Evalueert regelmatig eigen werk en de prestaties van het team en teamgenoten. Benoemt wat goed ging en waar verbetering nodig is. Geeft waar nodig feedback en feedforward.',
            'competencies' => ['Samenwerken', 'Overleggen', 'Kritisch kijken', 'Kritiek geven aan collega’s', 'Kritiek ontvangen van collega’s', 'Leren'],
            'criteria_25604' => [
                'Feedbackproces: Benoemt positieve en verbeterpunten van het proces van eigen en teamprestaties.',
                'Reactie op feedback: Reageert actief op ontvangen feedback.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'criteria_25998' => [
                'Evaluatieproces: Na oplevering zijn relevante punten voor evaluatie en reflectie benoemd over eigen prestatie en teamproces en/of werkwijze.',
                'Kwaliteitsdoelen stellen: Concrete nieuwe kwaliteitsdoelen voor eigen ontwikkeling en/of samenwerking zijn geformuleerd.',
                'Authenticiteit (cruciaal): Het ingeleverde werk is authentiek (eigen werk).',
            ],
            'evidence_examples' => ['Verslagen van bijeenkomsten', 'Notulen van vergaderingen', 'Projectkaarten', 'Reflectieverslag', 'Retrospectiveformulieren', 'Voortgangskaarten'],
        ],
    ];

    public function forQuestion(string $topic, string $question, ?string $workProcessCode = null): array
    {
        $general = [
            'over_de_opleiding' => 'Het portfolio-examen Software Developer toont aan dat de student als beginnend beroepsbeoefenaar op niveau 4 kan werken. Het portfolio is een verzameling bewijsstukken. De Xerte-module verwijst voor de beroepsvereisten naar het kwalificatiedossier Software Developer.',
            'bewijsstukken' => 'Per werkproces zijn minimaal 2, maar meestal meer bewijsstukken nodig. Bewijsstukken zijn tastbare producten zoals schermafdrukken, tekst, afbeeldingen, video of audio. Een losse bewering is geen bewijs zonder ondersteunend bewijs. Mogelijke bronnen zijn schoolopdrachten, schoolprojecten, externe projecten, stagewerk, werk, externe beoordelingen en certificaten. Oudere werkzaamheden als Software Developer mogen voor EVC bij aanlevering niet ouder zijn dan twee jaar. Bespreek de keuze met de LOBer.',
            'online_bewijs' => 'Neem bij een online bewijsbron de link op in het STARR-document en voeg ook een duidelijke schermafdruk van de belangrijkste gegevens toe.',
            'waardering' => 'De sterkte van bewijs hangt mede af van context (waar en met wie) en zelfstandigheid. De module beschrijft voor beide een score A (hoog), B (midden) of C (laag). Vermeld deze scores in het STARR-document.',
            'starr' => 'Na het verzamelen van bewijsstukken voor een werkproces schrijft de student één STARR-verslag over dat hele werkproces. Elk bewijsstuk krijgt daarin een hoofdstuk met Situatie, Taak, Actie, Resultaat en Reflectie. Beschrijf bij Actie stappen, successen en leermomenten; bij Resultaat het bewijs zelf en context/zelfstandigheid; bij Reflectie waarom het bewijs helpt om aan de eisen te voldoen. Het verslag moet overzichtelijk en duidelijk zijn. Bij 3 bewijsstukken voor een werkproces is er één STARR-verslag met 3 hoofdstukken.',
            'naamgeving' => 'STARR-bestandsnaam: studentnummer-achternaam-b1k1w1-starr.pdf (pas de werkprocescode aan). Het STARR-verslag is altijd PDF. Bijlagen krijgen logische namen, bijvoorbeeld studentnummer-achternaam-b1k1w1-klantgesprek.mp4.',
            'go_nogo' => 'Na een compleet portfolio kan via de LOBer een Go/NoGo worden aangevraagd. Twee onafhankelijke beoordelaars controleren kwaliteitseisen: tijdig uploaden, STARR-naamconventie, bruikbaarheid (leesbare schermafdrukken en teksten, volg- en zichtbare audio/video) en voldoende bewijsstukken. Deze controle beoordeelt niet het inhoudelijke niveau van STARR-reflecties en zegt niet of bewijsstukken voldoende niveau hebben om te slagen. GO betekent dat het portfolio aan deze kwaliteitseisen voldoet, maar garandeert geen slagen; inhoudelijk niveau wordt tijdens eindpresentatie en eindgesprek besproken. Bij NOGO ontvangt de student feedback en past het portfolio aan in overleg met de LOBer.',
            'presentatie_en_gesprek' => 'De eindpresentatie duurt maximaal 30 minuten en wordt met een PowerPoint ondersteund. De student laat ontwikkeling tijdens de opleiding zien. In het eindgesprek bespreekt de student met twee vakdocenten presentatie en portfoliostukken; de uitkomsten bepalen de diplomacijfers.',
            'portfolio_deadlines' => 'De module noemt deze portfolio-data voor studiejaar 2026/2027: periode 1 inleverdeadlines vrijdag 18 september 2026 om 12:00 en vrijdag 9 oktober 2026 om 12:00; eindgesprekken 5–9 oktober en 26–30 oktober 2026. Periode 2 deadlines vrijdag 6 november 2026 om 12:00 en vrijdag 11 december 2026 om 12:00; de module vermeldt eindgesprekken 23–27 november 2027 en 18–22 januari 2027. Periode 3 noemt vrijdag 5 februari 2027 om 12:00 als inlevermoment en vrijdag 19 maart 2027 om 12:00 als deadline; gesprekken zijn 1–5 maart en 5–9 april 2027. Periode 4 noemt vrijdag 21 mei 2027 om 12:00 als deadline en gesprekken 7–11 juni 2027. De module zegt dat eindgesprekken later worden ingepland en dat de student persoonlijk bericht ontvangt. De datumreeks 23–27 november 2027 staat zo op de bronpagina, hoewel de volgorde opvallend is; geef deze bronvermelding niet stilzwijgend gecorrigeerd weer. Uploads na de genoemde deadline worden niet beoordeeld in die periode; deelname schuift door naar de volgende periode. Bestanden die niet aan de naamconventie voldoen, worden niet beoordeeld.',
            'bewijsstuk_handreiking' => 'De handreiking bewijsstukken is een richtinggevend voorbeeld, geen vaste stappenplan of kant-en-klare oplossing. Studenten schrijven hun eigen bewijsstukken en STARR-documentatie.',
        ];

        $matchingProcesses = [];
        if ($workProcessCode && isset(self::PROCESSES[strtoupper($workProcessCode)])) {
            $matchingProcesses[strtoupper($workProcessCode)] = self::PROCESSES[strtoupper($workProcessCode)];
        } else {
            foreach (self::PROCESSES as $code => $process) {
                if (preg_match('/\b'.preg_quote($code, '/').'\b/i', $question)
                    || str_contains(mb_strtolower($question), mb_strtolower($process['title']))) {
                    $matchingProcesses[$code] = $process;
                }
            }
        }

        if ($topic === 'portfolio_info' && $matchingProcesses === [] && preg_match('/werkproces|kerntaak|bewijsstuk|criter|beoordel/i', $question)) {
            $matchingProcesses = self::PROCESSES;
        }

        $includedGeneral = $topic === 'portfolio_info'
            ? $general
            : array_intersect_key($general, array_flip(['bewijsstukken', 'online_bewijs', 'waardering', 'starr', 'naamgeving', 'go_nogo', 'bewijsstuk_handreiking']));

        return [
            'bron' => self::SOURCE_URL,
            'algemene_bronsecties' => [
                'bewijsstukken' => 'page2section2',
                'starr' => 'page2section3',
                'go_nogo' => 'page2section4',
                'presentatie_en_gesprek' => 'page2section5 en page2section6',
                'portfolio_deadlines' => 'page3section1',
                'bewijsstuk_handreiking' => 'page14section1',
            ],
            'algemene_informatie' => $includedGeneral,
            'werkprocessen' => $matchingProcesses,
            'beoordelingskaders' => ['crebo_25604', 'crebo_25998'],
        ];
    }
}
