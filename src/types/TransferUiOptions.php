<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class TransferUiOptions{
	public function __construct(
		public readonly ?string $titleText = null,
		public readonly ?string $bodyText = null,
		public readonly ?bool $titleVisible = null,
		public readonly ?bool $bodyVisible = null,
		public readonly ?string $cancelButtonText = null,
		public readonly ?bool $cancelButtonVisible = null,
		public readonly ?float $cancelButtonDelaySeconds = null,
	){}

	public static function read(ByteBufferReader $in) : self{
		return new self(
			CommonTypes::readOptional($in, CommonTypes::getString(...)),
			CommonTypes::readOptional($in, CommonTypes::getString(...)),
			CommonTypes::readOptional($in, CommonTypes::getBool(...)),
			CommonTypes::readOptional($in, CommonTypes::getBool(...)),
			CommonTypes::readOptional($in, CommonTypes::getString(...)),
			CommonTypes::readOptional($in, CommonTypes::getBool(...)),
			CommonTypes::readOptional($in, LE::readFloat(...)),
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::writeOptional($out, $this->titleText, CommonTypes::putString(...));
		CommonTypes::writeOptional($out, $this->bodyText, CommonTypes::putString(...));
		CommonTypes::writeOptional($out, $this->titleVisible, CommonTypes::putBool(...));
		CommonTypes::writeOptional($out, $this->bodyVisible, CommonTypes::putBool(...));
		CommonTypes::writeOptional($out, $this->cancelButtonText, CommonTypes::putString(...));
		CommonTypes::writeOptional($out, $this->cancelButtonVisible, CommonTypes::putBool(...));
		CommonTypes::writeOptional($out, $this->cancelButtonDelaySeconds, LE::writeFloat(...));
	}
}
