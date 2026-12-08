<?php declare(strict_types=1);

namespace App\Controller;

use Ibexa\Contracts\FieldTypeRichText\RichText\Converter as RichTextConverterInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RichTextController extends AbstractController
{
    public function __construct(private readonly RichTextConverterInterface $richTextOutputConverter) {}

    /**
     * Convert RichText DocBook XML into HTML 5.
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \RuntimeException If the request content isn't valid XML or can't be converted to HTML.
     */
    #[Route('/richtext-to-html5')]
    public function richTextToHtml5(Request $request): Response
    {
        $xml = new \DOMDocument();
        if (!$xml->loadXML($request->getContent())) {
            throw new \RuntimeException('Invalid DocBook XML.');
        }

        $html = $this->richTextOutputConverter->convert($xml)->saveHTML();
        if (false === $html) {
            throw new \RuntimeException('Unable to convert RichText to HTML.');
        }

        return new Response($html);
    }
}
